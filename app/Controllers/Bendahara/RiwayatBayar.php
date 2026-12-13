<?php
namespace App\Controllers\Bendahara;

use App\Controllers\BaseController;
use App\Models\PembayaranModel;

class RiwayatBayar extends BaseController
{
    public function index()
    {
        $pembayaranModel = new PembayaranModel();

        $riwayat = $pembayaranModel->select('pembayaran.*, anggota.nama as nama_anggota, anggota.id_anggota as kode_anggota, tagihan.judul as judul_tagihan, tagihan.status as status_tagihan')
            ->join('anggota', 'anggota.id = pembayaran.id_anggota')
            ->join('tagihan', 'tagihan.id = pembayaran.id_tagihan')
            ->where('pembayaran.status', 'success')
            ->orderBy('pembayaran.paid_at', 'DESC')
            ->paginate(10, 'riwayat');

        return view('bendahara/riwayat_bayar', [
            'title'   => 'Riwayat Pembayaran',
            'riwayat' => $riwayat,
            'pager'   => $pembayaranModel->pager,
        ]);
    }
}