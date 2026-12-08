<?php
namespace App\Models;
use CodeIgniter\Model;

class KasBesarModel extends Model
{
    protected $table         = 'kas_besar';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'tanggal','tipe','kategori','keterangan','nominal','created_by',
    ];
    protected $useTimestamps = true;

    public const KATEGORI_MASUK = [
        'Iuran Kas', 'Donasi', 'Sponsor', 'Bunga Bank', 'Lain-lain',
    ];
    public const KATEGORI_KELUAR = [
        'Konsumsi', 'Transport', 'Operasional', 'Kegiatan', 'Lain-lain',
    ];

    /**
     * Filter & paginate.
     */
    public function searchPaginate(
        string $tglFrom = '',
        string $tglTo = '',
        string $tipe = '',
        string $kategori = '',
        string $keyword = '',
        int $perPage = 20
    ) {
        if ($tglFrom !== '') $this->where('tanggal >=', $tglFrom);
        if ($tglTo   !== '') $this->where('tanggal <=', $tglTo);
        if ($tipe    !== '') $this->where('tipe', $tipe);
        if ($kategori !== '') $this->where('kategori', $kategori);
        if ($keyword !== '') {
            $this->groupStart()
                 ->like('keterangan', $keyword)
                 ->orLike('kategori', $keyword)
                 ->groupEnd();
        }
        $this->orderBy('tanggal', 'DESC')->orderBy('id', 'DESC');
        return $this->paginate($perPage);
    }

    /**
     * Ringkasan: total masuk, keluar, saldo. Optional filter bulan.
     * $tahunBulan = 'YYYY-MM' atau kosong untuk semua.
     */
    public function ringkasan(string $tahunBulan = ''): array
    {
        $db = $this->db->table('kas_besar');

        if ($tahunBulan !== '') {
            $start = $tahunBulan . '-01';
            $end   = date('Y-m-t', strtotime($start));
            $db->where('tanggal >=', $start)->where('tanggal <=', $end);
        }

        $masuk  = (float) ($db->selectSum('nominal', 'total')
                              ->where('tipe', 'masuk')
                              ->get()->getRow()->total ?? 0);

        $db2 = $this->db->table('kas_besar');
        if ($tahunBulan !== '') {
            $start = $tahunBulan . '-01';
            $end   = date('Y-m-t', strtotime($start));
            $db2->where('tanggal >=', $start)->where('tanggal <=', $end);
        }
        $keluar = (float) ($db2->selectSum('nominal', 'total')
                               ->where('tipe', 'keluar')
                               ->get()->getRow()->total ?? 0);

        return [
            'masuk'  => $masuk,
            'keluar' => $keluar,
            'saldo'  => $masuk - $keluar,
        ];
    }

    /**
     * Ringkasan total keseluruhan (tanpa filter bulan).
     */
    public function saldoTotal(): float
    {
        $r = $this->ringkasan('');
        return (float) $r['saldo'];
    }

    /**
     * Pemasuk & pengeluaran 6 bulan terakhir (untuk chart).
     */
    public function chart6Bulan(): array
    {
        $start = date('Y-m-01', strtotime('-5 months'));

        $rows = $this->db->table('kas_besar')
            ->select("DATE_FORMAT(tanggal, '%Y-%m') as bulan, tipe, SUM(nominal) as total", false)
            ->where('tanggal >=', $start)
            ->groupBy("DATE_FORMAT(tanggal, '%Y-%m'), tipe", false)
            ->get()->getResultArray();

        $byBulan = [];
        foreach ($rows as $r) {
            $byBulan[$r['bulan']][$r['tipe']] = (float) $r['total'];
        }

        $labels = []; $masuk = []; $keluar = [];
        for ($i = 0; $i < 6; $i++) {
            $key = date('Y-m', strtotime("-" . (5 - $i) . " months"));
            $labels[] = date('M Y', strtotime($key . '-01'));
            $masuk[]  = $byBulan[$key]['masuk']  ?? 0;
            $keluar[] = $byBulan[$key]['keluar'] ?? 0;
        }

        return ['labels' => $labels, 'masuk' => $masuk, 'keluar' => $keluar];
    }

    /**
     * 5 transaksi terakhir untuk preview di dashboard.
     */
    public function recent(int $limit = 5): array
    {
        return $this->orderBy('tanggal', 'DESC')->orderBy('id', 'DESC')->findAll($limit);
    }

    /**
     * Transaksi bulan tertentu untuk halaman anggota.
     */
    public function byBulan(string $tahunBulan): array
    {
        if ($tahunBulan === '') $tahunBulan = date('Y-m');
        $start = $tahunBulan . '-01';
        $end   = date('Y-m-t', strtotime($start));

        return $this->where('tanggal >=', $start)
                    ->where('tanggal <=', $end)
                    ->orderBy('tanggal', 'DESC')->orderBy('id', 'DESC')
                    ->findAll();
    }

    /**
     * Daftar bulan yang memiliki transaksi (untuk dropdown).
     */
    public function daftarBulan(): array
    {
        $rows = $this->db->table('kas_besar')
            ->select("DISTINCT DATE_FORMAT(tanggal, '%Y-%m') as bulan", false)
            ->orderBy('bulan', 'DESC')
            ->get()->getResultArray();

        return array_column($rows, 'bulan');
    }
}