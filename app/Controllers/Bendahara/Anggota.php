<?php
namespace App\Controllers\Bendahara;

use App\Controllers\BaseController;
use App\Models\AnggotaModel;
use App\Models\TagihanModel;
use App\Models\ActivityLogModel;

class Anggota extends BaseController
{
    protected AnggotaModel $anggotaModel;
    protected ActivityLogModel $log;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
        $this->log          = new ActivityLogModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');

        return view('bendahara/anggota/index', [
            'title'    => 'Daftar Anggota',
            'keyword'  => $keyword,
            'status'   => $status,
            'anggota'  => $this->anggotaModel->searchPaginate($keyword, $status, 15),
            'pager'    => $this->anggotaModel->pager,
            'readonly' => false,
        ]);
    }

    public function create()
    {
        return view('bendahara/anggota/form', [
            'title'   => 'Tambah Anggota',
            'anggota' => null,
        ]);
    }

    public function store()
    {
        $rules = $this->rules(null);
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->collectForm();
        $this->anggotaModel->insert($data);

        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'create_anggota', "Tambah anggota: {$data['nama']} ({$data['id_anggota']})");

        return redirect()->to('/bendahara/anggota')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $anggota = $this->anggotaModel->find($id);
        if (!$anggota) return redirect()->to('/bendahara/anggota')->with('error', 'Anggota tidak ditemukan.');

        return view('bendahara/anggota/form', [
            'title'   => 'Edit Anggota',
            'anggota' => $anggota,
        ]);
    }

    public function update(int $id)
    {
        $anggota = $this->anggotaModel->find($id);
        if (!$anggota) return redirect()->to('/bendahara/anggota')->with('error', 'Anggota tidak ditemukan.');

        $rules = $this->rules($id);
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->collectForm();
        $this->anggotaModel->update($id, $data);

        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'update_anggota', "Edit anggota: {$data['nama']} ({$data['id_anggota']})");

        return redirect()->to('/bendahara/anggota')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $anggota = $this->anggotaModel->find($id);
        if (!$anggota) return redirect()->to('/bendahara/anggota')->with('error', 'Anggota tidak ditemukan.');

        $countTagihan = (new TagihanModel())->where('id_anggota', $id)->countAllResults();
        if ($countTagihan > 0) {
            return redirect()->to('/bendahara/anggota')->with('error',
                "Tidak dapat menghapus: anggota punya {$countTagihan} tagihan. Nonaktifkan saja.");
        }

        $this->anggotaModel->delete($id);
        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'delete_anggota', "Hapus anggota: {$anggota['nama']} ({$anggota['id_anggota']})");

        return redirect()->to('/bendahara/anggota')->with('success', 'Anggota berhasil dihapus.');
    }

    // ⬇️ Detail pakai KODE anggota (string), bukan ID numerik
    public function detail(string $idAnggota)
    {
        $anggota = $this->anggotaModel->findByKode($idAnggota);
        if (!$anggota) {
            return redirect()->to('/bendahara/anggota')->with('error', 'Anggota tidak ditemukan.');
        }

        $tagihan = (new TagihanModel())->getByAnggota((int) $anggota['id']);
        $totalTagihan = 0; $totalBayar = 0;
        foreach ($tagihan as $t) {
            $totalTagihan += $t['nominal'];
            $totalBayar   += $t['nominal_terbayar'];
        }

        return view('bendahara/anggota/detail', [
            'title'         => 'Detail Anggota',
            'anggota'       => $anggota,
            'tagihan'       => $tagihan,
            'total_tagihan' => $totalTagihan,
            'total_bayar'   => $totalBayar,
            'readonly'      => false,
        ]);
    }

    public function importForm()
    {
        return view('bendahara/anggota/import', ['title' => 'Import Anggota']);
    }

    public function import()
    {
        $file = $this->request->getFile('csv_file');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }
        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, ['csv', 'txt'])) {
            return redirect()->back()->with('error', 'Hanya file CSV yang diizinkan.');
        }

        $handle = fopen($file->getTempName(), 'r');
        // Deteksi delimiter (koma atau titik koma)
        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        fgetcsv($handle, 0, $delimiter); // skip header

        $berhasil = 0; $gagal = 0; $errors = [];
        $rowNum = 1;

        $this->anggotaModel->db->transStart();

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rowNum++;
            // Skip baris kosong
            if (count($row) === 1 && trim((string) ($row[0] ?? '')) === '') continue;

            if (count($row) < 3) {
                $gagal++;
                $errors[] = "Baris {$rowNum}: kolom tidak lengkap (minimal ID, nama, tanggal lahir)";
                continue;
            }

            $idAnggota = trim((string) ($row[0] ?? ''));
            $nama      = trim((string) ($row[1] ?? ''));
            $tglRaw    = trim((string) ($row[2] ?? ''));
            $waRaw     = trim((string) ($row[3] ?? ''));
            $email     = trim((string) ($row[4] ?? ''));
            $alamat    = trim((string) ($row[5] ?? ''));

            // --- Validasi ID ---
            if (!preg_match('/^\d{8,16}$/', $idAnggota)) {
                $gagal++;
                $errors[] = "Baris {$rowNum}: ID '{$idAnggota}' harus 8-16 digit angka";
                continue;
            }
            if ($this->anggotaModel->findByKode($idAnggota)) {
                $gagal++;
                $errors[] = "Baris {$rowNum}: ID {$idAnggota} sudah terdaftar";
                continue;
            }

            // --- Validasi Nama ---
            if ($nama === '' || mb_strlen($nama) < 2) {
                $gagal++;
                $errors[] = "Baris {$rowNum}: nama minimal 2 karakter";
                continue;
            }

            // --- Normalisasi & validasi tanggal ---
            $tglLahir = $this->normalizeDate($tglRaw);
            if ($tglLahir === null) {
                $gagal++;
                $errors[] = "Baris {$rowNum}: tanggal lahir '{$tglRaw}' invalid. Format: Y-m-d (1995-03-15), d/m/Y (15/03/1995), atau YYYYMMDD (19950315)";
                continue;
            }

            // --- Normalisasi & validasi WA (opsional) ---
            $noWa = null;
            if ($waRaw !== '') {
                $noWa = $this->normalizePhone($waRaw);
                if ($noWa === null) {
                    $gagal++;
                    $errors[] = "Baris {$rowNum}: no WA '{$waRaw}' invalid. Format: 08xxx / 628xxx / +62xxx (total 10-15 digit)";
                    continue;
                }
            }

            // --- Email opsional ---
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $gagal++;
                $errors[] = "Baris {$rowNum}: email '{$email}' tidak valid";
                continue;
            }

            $this->anggotaModel->insert([
                'id_anggota'    => $idAnggota,
                'nama'          => $nama,
                'tanggal_lahir' => $tglLahir,
                'no_wa'         => $noWa,
                'email'         => $email !== '' ? $email : null,
                'alamat'        => $alamat !== '' ? $alamat : null,
                'status'        => 'aktif',
            ]);
            $berhasil++;
        }
        fclose($handle);
        $this->anggotaModel->db->transComplete();

        $msg = "Import selesai: {$berhasil} berhasil, {$gagal} gagal.";
        if ($errors) {
            return redirect()->to('/bendahara/anggota')->with('success', $msg)->with('errors', $errors);
        }
        return redirect()->to('/bendahara/anggota')->with('success', $msg);
    }

    /**
     * Normalisasi tanggal ke format Y-m-d.
     * Mendukung: Y-m-d, d/m/Y, d-m-Y, Y/m/d, d.m.Y, YYYYMMDD, DDMMYYYY, Excel serial.
     */
    protected function normalizeDate(string $d): ?string
    {
        $d = trim($d);
        if ($d === '') return null;

        // Format 8 digit tanpa separator (YYYYMMDD atau DDMMYYYY)
        if (preg_match('/^\d{8}$/', $d)) {
            $y1 = (int) substr($d, 0, 4);
            $y2 = (int) substr($d, 4, 4);

            if ($y1 >= 1900 && $y1 <= 2100) {
                $y = substr($d, 0, 4); $m = substr($d, 4, 2); $day = substr($d, 6, 2);
                if (checkdate((int) $m, (int) $day, (int) $y)) return "$y-$m-$day";
            }
            if ($y2 >= 1900 && $y2 <= 2100) {
                $day = substr($d, 0, 2); $m = substr($d, 2, 2); $y = substr($d, 4, 4);
                if (checkdate((int) $m, (int) $day, (int) $y)) return "$y-$m-$day";
            }
        }

        // Format umum dengan separator
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'd.m.Y'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $d);
            if ($dt && $dt->format($fmt) === $d) {
                return $dt->format('Y-m-d');
            }
        }

        // Excel serial date (contoh: 35065 = 1995-12-28)
        if (preg_match('/^\d{1,5}$/', $d)) {
            $serial = (int) $d;
            if ($serial > 1) {
                $unix = ($serial - 25569) * 86400;
                return gmdate('Y-m-d', $unix);
            }
        }

        return null;
    }

    /**
     * Normalisasi no WA ke format 62xxx.
     * Mendukung: 08xxx, 8xxx, 628xxx, +628xxx, dengan/tanpa spasi/tanda hubung.
     */
    protected function normalizePhone(string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', $phone);
        if ($digits === '') return null;

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        // 62 + 8-13 digit = total 10-15 digit
        if (!preg_match('/^62\d{8,13}$/', $digits)) return null;

        return $digits;
    }

    protected function collectForm(): array
    {
        return [
            'id_anggota'    => trim($this->request->getPost('id_anggota')),
            'nama'          => trim($this->request->getPost('nama')),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'no_wa'         => trim((string) $this->request->getPost('no_wa')),
            'email'         => trim((string) $this->request->getPost('email')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
            'status'        => $this->request->getPost('status') === 'nonaktif' ? 'nonaktif' : 'aktif',
        ];
    }

    protected function rules(?int $id = null): array
    {
        $unique = $id === null
            ? 'is_unique[anggota.id_anggota]'
            : "is_unique[anggota.id_anggota,id,{$id}]";

        return [
            'id_anggota'    => ['label' => 'ID Anggota', 'rules' => "required|min_length[8]|max_length[16]|{$unique}"],
            'nama'          => ['label' => 'Nama',       'rules' => 'required|min_length[2]|max_length[100]'],
            'tanggal_lahir' => ['label' => 'Tgl Lahir',  'rules' => 'required|valid_date[Y-m-d]'],
            'no_wa'         => ['label' => 'No. WA',     'rules' => 'permit_empty|max_length[20]'],
            'email'         => ['label' => 'Email',      'rules' => 'permit_empty|valid_email|max_length[150]'],
            'status'        => ['label' => 'Status',     'rules' => 'required|in_list[aktif,nonaktif]'],
        ];
    }
}