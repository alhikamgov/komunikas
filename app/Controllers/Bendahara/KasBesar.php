<?php
namespace App\Controllers\Bendahara;

use App\Controllers\BaseController;
use App\Libraries\ExcelGenerator;
use App\Libraries\PdfGenerator;
use App\Models\ActivityLogModel;
use App\Models\KasBesarModel;
use App\Models\PengaturanModel;

class KasBesar extends BaseController
{
    protected KasBesarModel $model;
    protected ActivityLogModel $log;

    public function __construct()
    {
        $this->model = new KasBesarModel();
        $this->log   = new ActivityLogModel();
    }

    public function index()
    {
        $tglFrom  = (string) ($this->request->getGet('tgl_from') ?: date('Y-m-01'));
        $tglTo    = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-t'));
        $tipe     = (string) $this->request->getGet('tipe');
        $kategori = (string) $this->request->getGet('kategori');
        $keyword  = trim((string) $this->request->getGet('q'));

        $data = $this->model->searchPaginate($tglFrom, $tglTo, $tipe, $kategori, $keyword, 20);
        $ringkasanFilter = ['masuk' => 0, 'keluar' => 0, 'saldo' => 0];
        foreach ($data as $d) {
            if ($d['tipe'] === 'masuk') $ringkasanFilter['masuk'] += (float) $d['nominal'];
            else                        $ringkasanFilter['keluar'] += (float) $d['nominal'];
        }
        $ringkasanFilter['saldo'] = $ringkasanFilter['masuk'] - $ringkasanFilter['keluar'];

        return view('bendahara/kasbesar/index', [
            'title'      => 'Kas Besar',
            'tglFrom'    => $tglFrom,
            'tglTo'      => $tglTo,
            'tipe'       => $tipe,
            'kategori'   => $kategori,
            'keyword'    => $keyword,
            'data'       => $data,
            'pager'      => $this->model->pager,
            'ringkasan'  => $ringkasanFilter,
            'saldoTotal' => $this->model->saldoTotal(),
            'readonly'   => false,
        ]);
    }

    public function create()
    {
        return view('bendahara/kasbesar/form', [
            'title'   => 'Tambah Transaksi Kas',
            'kas'     => null,
            'masuk'   => KasBesarModel::KATEGORI_MASUK,
            'keluar'  => KasBesarModel::KATEGORI_KELUAR,
        ]);
    }

    public function store()
    {
        $rules = $this->rules();
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->collectForm();
        $this->model->insert($data);

        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'create_kas_besar',
            "Tambah kas {$data['tipe']} {$data['kategori']} " . rupiah($data['nominal']));

        return redirect()->to('/bendahara/kas-besar')->with('success', 'Transaksi kas berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $kas = $this->model->find($id);
        if (!$kas) return redirect()->to('/bendahara/kas-besar')->with('error', 'Transaksi tidak ditemukan.');

        return view('bendahara/kasbesar/form', [
            'title'  => 'Edit Transaksi Kas',
            'kas'    => $kas,
            'masuk'  => KasBesarModel::KATEGORI_MASUK,
            'keluar' => KasBesarModel::KATEGORI_KELUAR,
        ]);
    }

    public function update(int $id)
    {
        $kas = $this->model->find($id);
        if (!$kas) return redirect()->to('/bendahara/kas-besar')->with('error', 'Transaksi tidak ditemukan.');

        $rules = $this->rules();
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->collectForm();
        $this->model->update($id, $data);

        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'update_kas_besar',
            "Edit kas {$data['tipe']} {$data['kategori']} " . rupiah($data['nominal']));

        return redirect()->to('/bendahara/kas-besar')->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $kas = $this->model->find($id);
        if (!$kas) return redirect()->to('/bendahara/kas-besar')->with('error', 'Transaksi tidak ditemukan.');

        $this->model->delete($id);
        $this->log->catat('bendahara', session()->get('bendahara_id'), session()->get('bendahara_nama'),
            'delete_kas_besar',
            "Hapus kas {$kas['tipe']} {$kas['kategori']} " . rupiah($kas['nominal']));

        return redirect()->to('/bendahara/kas-besar')->with('success', 'Transaksi kas berhasil dihapus.');
    }

    // ============ EXPORT ============

    public function exportPdf()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-m-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-t'));
        $tipe    = (string) $this->request->getGet('tipe');

        $data = $this->model->searchPaginate($tglFrom, $tglTo, $tipe, '', '', 1000);

        $total = ['masuk' => 0, 'keluar' => 0];
        foreach ($data as $d) {
            if ($d['tipe'] === 'masuk') $total['masuk'] += (float) $d['nominal'];
            else                        $total['keluar'] += (float) $d['nominal'];
        }

        $html = view('bendahara/kasbesar/pdf', [
            'tglFrom'    => $tglFrom,
            'tglTo'      => $tglTo,
            'tipe'       => $tipe,
            'data'       => $data,
            'total'      => $total,
            'pengaturan' => (new PengaturanModel())->getAll(),
        ]);
        (new PdfGenerator())->download($html, "Kas-Besar-{$tglFrom}_sd_{$tglTo}.pdf", 'A4', 'landscape');
    }

    public function exportExcel()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-m-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-t'));
        $tipe    = (string) $this->request->getGet('tipe');

        $data = $this->model->searchPaginate($tglFrom, $tglTo, $tipe, '', '', 1000);

        $excel = new ExcelGenerator('Kas Besar');
        $sheet = $excel->sheet();

        $sheet->setCellValue('A1', 'Buku Kas Besar');
        $excel->title(1, 6);
        $sheet->setCellValue('A2', 'Periode: ' . tanggal_indo($tglFrom) . ' — ' . tanggal_indo($tglTo));

        $sheet->fromArray([
            'Tanggal', 'Tipe', 'Kategori', 'Keterangan', 'Nominal',
        ], null, 'A4');
        $excel->header(4, 5);

        $row = 5;
        $total = ['masuk' => 0, 'keluar' => 0];
        foreach ($data as $d) {
            $sheet->fromArray([
                date('d/m/Y', strtotime($d['tanggal'])),
                strtoupper($d['tipe']),
                $d['kategori'],
                $d['keterangan'] ?: '-',
                (float) $d['nominal'],
            ], null, "A{$row}");
            if ($d['tipe'] === 'masuk') $total['masuk'] += (float) $d['nominal'];
            else                        $total['keluar'] += (float) $d['nominal'];
            $row++;
        }

        $sheet->fromArray(['TOTAL MASUK', '', '', '', $total['masuk']], null, "A{$row}");
        $excel->total($row, 5);
        $row++;
        $sheet->fromArray(['TOTAL KELUAR', '', '', '', $total['keluar']], null, "A{$row}");
        $excel->total($row, 5);
        $row++;
        $sheet->fromArray(['SALDO', '', '', '', $total['masuk'] - $total['keluar']], null, "A{$row}");
        $excel->total($row, 5);

        $excel->currency(['E'], 5, $row);
        $excel->autoSize();
        $excel->download("Kas-Besar-{$tglFrom}_sd_{$tglTo}.xlsx");
    }

    // ============ HELPER ============

    protected function collectForm(): array
    {
        return [
            'tanggal'    => (string) $this->request->getPost('tanggal'),
            'tipe'       => $this->request->getPost('tipe') === 'keluar' ? 'keluar' : 'masuk',
            'kategori'   => (string) $this->request->getPost('kategori'),
            'keterangan' => (string) $this->request->getPost('keterangan'),
            'nominal'    => (float) $this->request->getPost('nominal'),
            'created_by' => (int) session()->get('bendahara_id'),
        ];
    }

    protected function rules(): array
    {
        return [
            'tanggal'  => ['label' => 'Tanggal',  'rules' => 'required|valid_date[Y-m-d]'],
            'tipe'     => ['label' => 'Tipe',     'rules' => 'required|in_list[masuk,keluar]'],
            'kategori' => ['label' => 'Kategori', 'rules' => 'required|max_length[50]'],
            'nominal'  => ['label' => 'Nominal',  'rules' => 'required|numeric|greater_than[0]'],
        ];
    }
}