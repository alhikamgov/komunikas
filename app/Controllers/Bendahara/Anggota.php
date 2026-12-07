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

    public function detail(int $id)
    {
        $anggota = $this->anggotaModel->find($id);
        if (!$anggota) return redirect()->to('/bendahara/anggota')->with('error', 'Anggota tidak ditemukan.');

        $tagihan = (new TagihanModel())->getByAnggota($id);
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
        $header = fgetcsv($handle);
        $berhasil = 0; $gagal = 0; $errors = [];
        $rowNum = 1;

        $this->anggotaModel->db->transStart();

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (count($row) < 3) { $gagal++; $errors[] = "Baris {$rowNum}: kolom tidak lengkap"; continue; }

            $data = [
                'id_anggota'    => trim($row[0] ?? ''),
                'nama'          => trim($row[1] ?? ''),
                'tanggal_lahir' => trim($row[2] ?? ''),
                'no_wa'         => trim($row[3] ?? ''),
                'email'         => trim($row[4] ?? ''),
                'alamat'        => trim($row[5] ?? ''),
                'status'        => 'aktif',
            ];

            if (strlen($data['id_anggota']) < 8) { $gagal++; $errors[] = "Baris {$rowNum}: ID < 8 digit"; continue; }
            if ($data['nama'] === '') { $gagal++; $errors[] = "Baris {$rowNum}: nama kosong"; continue; }
            if (!$this->isValidDate($data['tanggal_lahir'])) { $gagal++; $errors[] = "Baris {$rowNum}: tanggal lahir invalid (pakai Y-m-d)"; continue; }
            if ($this->anggotaModel->findByKode($data['id_anggota'])) { $gagal++; $errors[] = "Baris {$rowNum}: ID sudah ada"; continue; }

            $this->anggotaModel->insert($data);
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

    protected function isValidDate(string $d): bool
    {
        $dt = \DateTime::createFromFormat('Y-m-d', $d);
        return $dt && $dt->format('Y-m-d') === $d;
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