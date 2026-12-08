<?php
namespace App\Controllers\Bendahara;

use App\Controllers\BaseController;
use App\Libraries\ExcelGenerator;
use App\Libraries\PdfGenerator;
use App\Models\LaporanModel;
use App\Models\PengaturanModel;

class Laporan extends BaseController
{
    protected LaporanModel $laporanModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
    }

    public function index()
    {
        return view('bendahara/laporan/index', [
            'title'    => 'Laporan',
            'readonly' => false,
        ]);
    }

    // ============ VIEW ============

    public function bulanan()
    {
        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));
        return view('bendahara/laporan/bulanan', [
            'title'    => 'Laporan Bulanan',
            'tahun'    => $tahun,
            'rekap'    => $this->laporanModel->rekapBulanan($tahun),
            'readonly' => false,
        ]);
    }

    public function anggota()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-01-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));
        return view('bendahara/laporan/anggota', [
            'title'    => 'Laporan Per Anggota',
            'tglFrom'  => $tglFrom,
            'tglTo'    => $tglTo,
            'data'     => $this->laporanModel->rekapPerAnggota($tglFrom, $tglTo),
            'readonly' => false,
        ]);
    }

    public function tagihan()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-m-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));
        $status  = (string) ($this->request->getGet('status')   ?: '');
        $data    = $this->laporanModel->daftarTagihan($tglFrom, $tglTo, $status);

        $total = ['nominal' => 0, 'terbayar' => 0, 'tunggakan' => 0];
        foreach ($data as $t) {
            $total['nominal']   += (float) $t['nominal'];
            $total['terbayar']  += (float) $t['nominal_terbayar'];
            $total['tunggakan'] += ((float) $t['nominal'] - (float) $t['nominal_terbayar']);
        }

        return view('bendahara/laporan/tagihan', [
            'title'    => 'Laporan Per Tagihan',
            'tglFrom'  => $tglFrom,
            'tglTo'    => $tglTo,
            'status'   => $status,
            'data'     => $data,
            'total'    => $total,
            'readonly' => false,
        ]);
    }

    // ============ EXPORT PDF ============

    public function exportBulananPdf()
    {
        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $html = view('bendahara/laporan/pdf/bulanan', [
            'tahun'      => $tahun,
            'rekap'      => $this->laporanModel->rekapBulanan($tahun),
            'pengaturan' => (new PengaturanModel())->getAll(),
        ]);
        (new PdfGenerator())->download($html, "Laporan-Bulanan-{$tahun}.pdf", 'A4', 'landscape');
    }

    public function exportAnggotaPdf()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-01-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));
        $html = view('bendahara/laporan/pdf/anggota', [
            'tglFrom'    => $tglFrom,
            'tglTo'      => $tglTo,
            'data'       => $this->laporanModel->rekapPerAnggota($tglFrom, $tglTo),
            'pengaturan' => (new PengaturanModel())->getAll(),
        ]);
        (new PdfGenerator())->download($html, "Laporan-Per-Anggota-{$tglFrom}_sd_{$tglTo}.pdf");
    }

    public function exportTagihanPdf()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-m-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));
        $status  = (string) ($this->request->getGet('status')   ?: '');
        $data    = $this->laporanModel->daftarTagihan($tglFrom, $tglTo, $status);

        $total = ['nominal' => 0, 'terbayar' => 0, 'tunggakan' => 0];
        foreach ($data as $t) {
            $total['nominal']   += (float) $t['nominal'];
            $total['terbayar']  += (float) $t['nominal_terbayar'];
            $total['tunggakan'] += ((float) $t['nominal'] - (float) $t['nominal_terbayar']);
        }

        $html = view('bendahara/laporan/pdf/tagihan', [
            'tglFrom'    => $tglFrom,
            'tglTo'      => $tglTo,
            'status'     => $status,
            'data'       => $data,
            'total'      => $total,
            'pengaturan' => (new PengaturanModel())->getAll(),
        ]);
        (new PdfGenerator())->download($html, "Laporan-Per-Tagihan-{$tglFrom}_sd_{$tglTo}.pdf", 'A4', 'landscape');
    }

    // ============ EXPORT EXCEL ============

    public function exportBulananExcel()
    {
        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $rekap = $this->laporanModel->rekapBulanan($tahun);

        $excel = new ExcelGenerator("Laporan Bulanan {$tahun}");
        $sheet = $excel->sheet();

        $sheet->setCellValue('A1', 'Laporan Rekap Bulanan Tahun ' . $tahun);
        $excel->title(1, 9);

        $sheet->fromArray([
            'Bulan', 'Jumlah Tagihan', 'Total Tagihan', 'Terbayar', 'Tunggakan',
            'Lunas', 'Belum Bayar', 'Sebagian', 'Overdue',
        ], null, 'A3');
        $excel->header(3, 9);

        $row = 4;
        $total = ['jumlah' => 0, 'tagihan' => 0, 'terbayar' => 0, 'tunggakan' => 0,
                  'lunas' => 0, 'unpaid' => 0, 'partial' => 0, 'overdue' => 0];
        foreach ($rekap as $r) {
            $sheet->fromArray([
                $r['bulan'], $r['jumlah_tagihan'], $r['total_tagihan'], $r['total_terbayar'],
                $r['total_tunggakan'], $r['lunas'], $r['unpaid'], $r['partial'], $r['overdue'],
            ], null, "A{$row}");
            $total['jumlah']     += $r['jumlah_tagihan'];
            $total['tagihan']    += $r['total_tagihan'];
            $total['terbayar']   += $r['total_terbayar'];
            $total['tunggakan']  += $r['total_tunggakan'];
            $total['lunas']      += $r['lunas'];
            $total['unpaid']     += $r['unpaid'];
            $total['partial']    += $r['partial'];
            $total['overdue']    += $r['overdue'];
            $row++;
        }

        $sheet->fromArray([
            'TOTAL', $total['jumlah'], $total['tagihan'], $total['terbayar'],
            $total['tunggakan'], $total['lunas'], $total['unpaid'],
            $total['partial'], $total['overdue'],
        ], null, "A{$row}");
        $excel->total($row, 9);

        $excel->currency(['C', 'D', 'E'], 4, $row);
        $excel->autoSize();
        $excel->download("Laporan-Bulanan-{$tahun}.xlsx");
    }

    public function exportAnggotaExcel()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-01-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));
        $data    = $this->laporanModel->rekapPerAnggota($tglFrom, $tglTo);

        $excel = new ExcelGenerator('Laporan Per Anggota');
        $sheet = $excel->sheet();

        $sheet->setCellValue('A1', 'Laporan Rekap Per Anggota');
        $excel->title(1, 7);
        $sheet->setCellValue('A2', 'Periode: ' . tanggal_indo($tglFrom) . ' — ' . tanggal_indo($tglTo));

        $sheet->fromArray([
            'ID Anggota', 'Nama', 'Jumlah Tagihan', 'Total Tagihan', 'Terbayar', 'Tunggakan',
        ], null, 'A4');
        $excel->header(4, 6);

        $row = 5;
        $total = ['jumlah' => 0, 'tagihan' => 0, 'terbayar' => 0, 'tunggakan' => 0];
        foreach ($data as $d) {
            $sheet->fromArray([
                $d['kode'], $d['nama'], (int) $d['jumlah_tagihan'],
                (float) $d['total_tagihan'], (float) $d['total_terbayar'], (float) $d['total_tunggakan'],
            ], null, "A{$row}");
            $total['jumlah']    += (int) $d['jumlah_tagihan'];
            $total['tagihan']   += (float) $d['total_tagihan'];
            $total['terbayar']  += (float) $d['total_terbayar'];
            $total['tunggakan'] += (float) $d['total_tunggakan'];
            $row++;
        }

        $sheet->fromArray([
            'TOTAL', '', $total['jumlah'], $total['tagihan'], $total['terbayar'], $total['tunggakan'],
        ], null, "A{$row}");
        $excel->total($row, 6);

        $excel->currency(['D', 'E', 'F'], 5, $row);
        $excel->autoSize();
        $excel->download("Laporan-Per-Anggota-{$tglFrom}_sd_{$tglTo}.xlsx");
    }

    public function exportTagihanExcel()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-m-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));
        $status  = (string) ($this->request->getGet('status')   ?: '');
        $data    = $this->laporanModel->daftarTagihan($tglFrom, $tglTo, $status);

        $excel = new ExcelGenerator('Laporan Per Tagihan');
        $sheet = $excel->sheet();

        $sheet->setCellValue('A1', 'Laporan Daftar Tagihan');
        $excel->title(1, 9);
        $sheet->setCellValue('A2', 'Periode: ' . tanggal_indo($tglFrom) . ' — ' . tanggal_indo($tglTo)
            . ($status !== '' ? ' | Status: ' . ucfirst($status) : ''));

        $sheet->fromArray([
            'Order ID', 'Anggota', 'Judul', 'Jatuh Tempo',
            'Nominal', 'Terbayar', 'Tunggakan', 'Status',
        ], null, 'A4');
        $excel->header(4, 8);

        $row = 5;
        $total = ['nominal' => 0, 'terbayar' => 0, 'tunggakan' => 0];
        foreach ($data as $d) {
            $tunggakan = (float) $d['nominal'] - (float) $d['nominal_terbayar'];
            $sheet->fromArray([
                $d['order_id'],
                $d['kode_anggota'] . ' - ' . $d['nama_anggota'],
                $d['judul'],
                date('d/m/Y', strtotime($d['jatuh_tempo'])),
                (float) $d['nominal'],
                (float) $d['nominal_terbayar'],
                $tunggakan,
                strtoupper($d['status']),
            ], null, "A{$row}");
            $total['nominal']   += (float) $d['nominal'];
            $total['terbayar']  += (float) $d['nominal_terbayar'];
            $total['tunggakan'] += $tunggakan;
            $row++;
        }

        $sheet->fromArray([
            'TOTAL', '', '', '', $total['nominal'], $total['terbayar'], $total['tunggakan'], '',
        ], null, "A{$row}");
        $excel->total($row, 8);

        $excel->currency(['E', 'F', 'G'], 5, $row);
        $excel->autoSize();
        $excel->download("Laporan-Per-Tagihan-{$tglFrom}_sd_{$tglTo}.xlsx");
    }
}