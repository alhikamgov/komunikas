<?php
namespace App\Models;
use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table         = 'tagihan';
    protected $primaryKey    = 'id';
    protected $allowedFields = [];
    protected $useTimestamps = false;

    /**
     * Rekap 12 bulan untuk 1 tahun.
     */
    public function rekapBulanan(int $tahun): array
    {
        $rows = $this->db->table('tagihan')
            ->select("MONTH(created_at) as bulan,
                      COUNT(*) as jumlah_tagihan,
                      COALESCE(SUM(nominal), 0) as total_tagihan,
                      COALESCE(SUM(nominal_terbayar), 0) as total_terbayar,
                      COALESCE(SUM(nominal - nominal_terbayar), 0) as total_tunggakan,
                      SUM(CASE WHEN status='paid' THEN 1 ELSE 0 END) as lunas,
                      SUM(CASE WHEN status='unpaid' THEN 1 ELSE 0 END) as unpaid,
                      SUM(CASE WHEN status='partial' THEN 1 ELSE 0 END) as partial,
                      SUM(CASE WHEN status='overdue' THEN 1 ELSE 0 END) as overdue", false)
            ->where('YEAR(created_at)', $tahun)
            ->groupBy('MONTH(created_at)')
            ->orderBy('bulan', 'ASC')
            ->get()->getResultArray();

        $byBulan = [];
        foreach ($rows as $r) $byBulan[(int) $r['bulan']] = $r;

        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $r = $byBulan[$i] ?? null;
            $result[] = [
                'bulan_num'       => $i,
                'bulan'           => bulan_indo($i),
                'jumlah_tagihan'  => (int)   ($r['jumlah_tagihan']  ?? 0),
                'total_tagihan'   => (float) ($r['total_tagihan']   ?? 0),
                'total_terbayar'  => (float) ($r['total_terbayar']  ?? 0),
                'total_tunggakan' => (float) ($r['total_tunggakan'] ?? 0),
                'lunas'           => (int)   ($r['lunas']   ?? 0),
                'unpaid'          => (int)   ($r['unpaid']  ?? 0),
                'partial'         => (int)   ($r['partial'] ?? 0),
                'overdue'         => (int)   ($r['overdue'] ?? 0),
            ];
        }
        return $result;
    }

    /**
     * Rekap per anggota dalam rentang tanggal (semua anggota aktif).
     */
    public function rekapPerAnggota(string $tglFrom, string $tglTo): array
    {
        $from = $tglFrom . ' 00:00:00';
        $to   = $tglTo   . ' 23:59:59';

        return $this->db->table('anggota a')
            ->select("a.id, a.id_anggota as kode, a.nama, a.status as status_anggota,
                      COUNT(t.id) as jumlah_tagihan,
                      COALESCE(SUM(t.nominal), 0) as total_tagihan,
                      COALESCE(SUM(t.nominal_terbayar), 0) as total_terbayar,
                      COALESCE(SUM(t.nominal - t.nominal_terbayar), 0) as total_tunggakan", false)
            ->join('tagihan t',
                "t.id_anggota = a.id AND t.created_at BETWEEN " .
                $this->db->escape($from) . " AND " . $this->db->escape($to),
                'left')
            ->where('a.status', 'aktif')
            ->groupBy('a.id')
            ->orderBy('a.nama', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Daftar tagihan dalam rentang tanggal dengan filter status opsional.
     */
    public function daftarTagihan(string $tglFrom, string $tglTo, string $status = ''): array
    {
        $builder = $this->db->table('tagihan t')
            ->select('t.*, a.nama as nama_anggota, a.id_anggota as kode_anggota')
            ->join('anggota a', 'a.id = t.id_anggota')
            ->where('t.created_at >=', $tglFrom . ' 00:00:00')
            ->where('t.created_at <=', $tglTo . ' 23:59:59');

        if ($status !== '') {
            $builder->where('t.status', $status);
        }

        $builder->orderBy('t.created_at', 'DESC')->orderBy('t.id', 'DESC');
        return $builder->get()->getResultArray();
    }
}