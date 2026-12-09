<?php
namespace App\Controllers\Bendahara;

use App\Controllers\BaseController;
use App\Models\AnggotaModel;
use App\Models\TagihanModel;
use App\Models\PembayaranModel;
use App\Models\ActivityLogModel;

class Tagihan extends BaseController
{
    protected TagihanModel $tagihanModel;
    protected AnggotaModel $anggotaModel;
    protected ActivityLogModel $log;

    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
        $this->anggotaModel = new AnggotaModel();
        $this->log          = new ActivityLogModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $periode = trim((string) $this->request->getGet('periode'));

        return view('bendahara/tagihan/index', [
            'title'    => 'Daftar Tagihan',
            'keyword'  => $keyword,
            'status'   => $status,
            'periode'  => $periode,
            'tagihan'  => $this->tagihanModel->searchPaginate($keyword, $status, $periode, 10),
            'pager'    => $this->tagihanModel->pager,
            'readonly' => false,
        ]);
    }

    public function create()
    {
        return view('bendahara/tagihan/form', [
            'title'   => 'Tambah Tagihan (Single)',
            'tagihan' => null,
            'anggota' => $this->anggotaModel->where('status', 'aktif')->orderBy('nama')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'id_anggota'  => ['label' => 'Anggota',     'rules' => 'required|is_natural_no_zero'],
            'judul'       => ['label' => 'Judul',       'rules' => 'required|min_length[2]|max_length[200]'],
            'nominal'     => ['label' => 'Nominal',     'rules' => 'required|numeric|greater_than[0]'],
            'jatuh_tempo' => ['label' => 'Jatuh Tempo', 'rules' => 'required|valid_date[Y-m-d]'],
            'periode'     => ['label' => 'Periode',     'rules' => 'permit_empty|max_length[50]'],
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $jatuhTempo = $this->request->getPost('jatuh_tempo');
        $data = [
            'order_id'    => $this->tagihanModel->generateOrderId(),
            'id_anggota'  => (int) $this->request->getPost('id_anggota'),
            'judul'       => $this->request->getPost('judul'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'nominal'     => (float) $this->request->getPost('nominal'),
            'periode'     => $this->request->getPost('periode'),
            'jatuh_tempo' => $jatuhTempo,
            'status'      => strtotime($jatuhTempo) < strtotime(date('Y-m-d')) ? 'overdue' : 'unpaid',
            'created_by'  => session()->get('bendahara_id'),
        ];

        $this->tagihanModel->insert($data);

        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'create_tagihan', "Buat tagihan {$data['order_id']}: {$data['judul']}");

        return redirect()->to('/bendahara/tagihan')->with('success', 'Tagihan berhasil dibuat.');
    }

    public function massalForm()
    {
        return view('bendahara/tagihan/massal', [
            'title'   => 'Tambah Tagihan (Massal)',
            'anggota' => $this->anggotaModel->where('status', 'aktif')->orderBy('nama')->findAll(),
        ]);
    }

    public function storeMassal()
    {
        $judul      = trim((string) $this->request->getPost('judul'));
        $deskripsi  = (string) $this->request->getPost('deskripsi');
        $periode    = (string) $this->request->getPost('periode');
        $jatuhTempo = (string) $this->request->getPost('jatuh_tempo');
        $anggotaIds = (array) $this->request->getPost('anggota_id');
        $nominals   = (array) $this->request->getPost('nominal');

        if (!$judul || !$jatuhTempo || empty($anggotaIds)) {
            return redirect()->back()->withInput()->with('error',
                'Judul, jatuh tempo, dan minimal 1 anggota wajib diisi.');
        }

        $status = strtotime($jatuhTempo) < strtotime(date('Y-m-d')) ? 'overdue' : 'unpaid';
        $bendaharaId = session()->get('bendahara_id');
        $created = 0; $skipped = 0;

        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($anggotaIds as $anggotaId) {
            $nominal = (float) ($nominals[$anggotaId] ?? 0);
            if ($nominal <= 0) { $skipped++; continue; }

            $this->tagihanModel->insert([
                'order_id'    => $this->tagihanModel->generateOrderId(),
                'id_anggota'  => (int) $anggotaId,
                'judul'       => $judul,
                'deskripsi'   => $deskripsi,
                'nominal'     => $nominal,
                'periode'     => $periode,
                'jatuh_tempo' => $jatuhTempo,
                'status'      => $status,
                'created_by'  => $bendaharaId,
            ]);
            $created++;
        }
        $db->transComplete();

        $this->log->catat('bendahara', $bendaharaId, session()->get('bendahara_nama'),
            'create_tagihan_massal', "Buat {$created} tagihan massal: {$judul}");

        return redirect()->to('/bendahara/tagihan')->with('success',
            "Berhasil membuat {$created} tagihan." . ($skipped ? " ({$skipped} baris dilewati karena nominal 0)" : ''));
    }

    public function edit(int $id)
    {
        $tagihan = $this->tagihanModel->find($id);
        if (!$tagihan) return redirect()->to('/bendahara/tagihan')->with('error', 'Tagihan tidak ditemukan.');

        if ((new PembayaranModel())->hasPayment($id)) {
            return redirect()->to('/bendahara/tagihan')->with('error',
                'Tagihan sudah ada pembayaran, tidak dapat diubah.');
        }

        return view('bendahara/tagihan/form', [
            'title'   => 'Edit Tagihan',
            'tagihan' => $tagihan,
            'anggota' => $this->anggotaModel->where('status', 'aktif')->orderBy('nama')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $tagihan = $this->tagihanModel->find($id);
        if (!$tagihan) return redirect()->to('/bendahara/tagihan')->with('error', 'Tagihan tidak ditemukan.');

        if ((new PembayaranModel())->hasPayment($id)) {
            return redirect()->to('/bendahara/tagihan')->with('error', 'Tagihan sudah ada pembayaran.');
        }

        $rules = [
            'judul'       => ['label' => 'Judul',       'rules' => 'required|min_length[2]|max_length[200]'],
            'nominal'     => ['label' => 'Nominal',     'rules' => 'required|numeric|greater_than[0]'],
            'jatuh_tempo' => ['label' => 'Jatuh Tempo', 'rules' => 'required|valid_date[Y-m-d]'],
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $jatuhTempo = $this->request->getPost('jatuh_tempo');
        $status = strtotime($jatuhTempo) < strtotime(date('Y-m-d')) ? 'overdue' : 'unpaid';

        $this->tagihanModel->update($id, [
            'judul'       => $this->request->getPost('judul'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'nominal'     => (float) $this->request->getPost('nominal'),
            'periode'     => $this->request->getPost('periode'),
            'jatuh_tempo' => $jatuhTempo,
            'status'      => $status,
        ]);

        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'update_tagihan', "Edit tagihan {$tagihan['order_id']}");

        return redirect()->to('/bendahara/tagihan')->with('success', 'Tagihan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $tagihan = $this->tagihanModel->find($id);
        if (!$tagihan) return redirect()->to('/bendahara/tagihan')->with('error', 'Tagihan tidak ditemukan.');

        if ((new PembayaranModel())->hasPayment($id)) {
            return redirect()->to('/bendahara/tagihan')->with('error', 'Tagihan sudah ada pembayaran, tidak dapat dihapus.');
        }

        $this->tagihanModel->delete($id);
        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'delete_tagihan', "Hapus tagihan {$tagihan['order_id']}");

        return redirect()->to('/bendahara/tagihan')->with('success', 'Tagihan berhasil dihapus.');
    }

    public function detail(int $id)
    {
        $tagihan = $this->tagihanModel->getWithAnggota($id);
        if (!$tagihan) return redirect()->to('/bendahara/tagihan')->with('error', 'Tagihan tidak ditemukan.');

        return view('bendahara/tagihan/detail', [
            'title'      => 'Detail Tagihan',
            'tagihan'    => $tagihan,
            'pembayaran' => (new PembayaranModel())->getByTagihan($id),
            'readonly'   => false,
        ]);
    }
}