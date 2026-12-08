<?php
namespace App\Controllers\Bendahara;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\PengaturanModel;

class Pengaturan extends BaseController
{
    protected PengaturanModel $model;
    protected ActivityLogModel $log;

    public function __construct()
    {
        $this->model = new PengaturanModel();
        $this->log   = new ActivityLogModel();
    }

    public function index()
    {
        return view('bendahara/pengaturan/index', [
            'title'   => 'Pengaturan Sistem',
            'setting' => $this->model->getAll(),
        ]);
    }

    public function update()
    {
        // ---------- Field teks ----------
        $fields = [
            'nama_organisasi', 'deskripsi', 'kontak', 'alamat',
            'wa_bendahara',
            'doku_client_id', 'doku_secret', 'fonnte_token',
            'tema_primary', 'tema_primary_dark', 'tema_secondary',
        ];
        foreach ($fields as $f) {
            $val = trim((string) $this->request->getPost($f));
            $this->model->setVal($f, $val);
        }

        // ---------- Validasi warna tema (harus hex) ----------
        foreach (['tema_primary', 'tema_primary_dark', 'tema_secondary'] as $f) {
            $v = (string) $this->model->getVal($f, '');
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $v)) {
                return redirect()->back()->with('error', "Warna {$f} tidak valid. Harus format hex (mis. #7FB77E).");
            }
        }

        // ---------- Hapus logo ----------
        if ($this->request->getPost('clear_logo')) {
            $old = (string) $this->model->getVal('logo', '');
            if ($old !== '' && file_exists(FCPATH . $old)) {
                @unlink(FCPATH . $old);
            }
            $this->model->setVal('logo', '');
        }

        // ---------- Upload logo baru ----------
        $file = $this->request->getFile('logo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = strtolower($file->getClientExtension());
            if (!in_array($ext, ['png', 'jpg', 'jpeg', 'svg', 'webp'], true)) {
                return redirect()->back()->with('error', 'Logo harus PNG/JPG/SVG/WEBP.');
            }
            if ($file->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->with('error', 'Ukuran logo maksimal 2MB.');
            }

            $dir = FCPATH . 'uploads/logo';
            if (!is_dir($dir)) @mkdir($dir, 0755, true);

            $newName = 'logo-' . time() . '.' . $ext;
            $file->move($dir, $newName);

            // Hapus logo lama
            $old = (string) $this->model->getVal('logo', '');
            if ($old !== '' && file_exists(FCPATH . $old)) {
                @unlink(FCPATH . $old);
            }

            $this->model->setVal('logo', 'uploads/logo/' . $newName);
        }

        // ---------- Audit ----------
        $this->log->catat(
            'bendahara',
            (int) session()->get('bendahara_id'),
            (string) session()->get('bendahara_nama'),
            'update_pengaturan',
            'Memperbarui pengaturan sistem'
        );

        return redirect()->to('/bendahara/pengaturan')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}