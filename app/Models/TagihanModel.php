<?php
namespace App\Models;
use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table         = 'tagihan';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'order_id','id_anggota','judul','deskripsi','nominal',
        'nominal_terbayar','periode','jatuh_tempo','status','created_by',
    ];
    protected $useTimestamps = true;

    public function generateOrderId(): string
    {
        $today = date('Ymd');
        $last = $this->where('order_id LIKE', "KAS-{$today}-%")
                     ->orderBy('id', 'DESC')
                     ->first();
        $counter = 1;
        if ($last) {
            $parts = explode('-', $last['order_id']);
            $counter = (int) end($parts) + 1;
        }
        return 'KAS-' . $today . '-' . str_pad($counter, 4, '0', STR_PAD_LEFT);
    }

    public function refreshOverdue(): void
    {
        $this->where('jatuh_tempo <', date('Y-m-d'))
             ->whereIn('status', ['unpaid', 'partial'])
             ->set('status', 'overdue')
             ->update();
    }

    public function searchPaginate(string $keyword = '', string $status = '', string $periode = '', int $perPage = 15)
    {
        $this->select('tagihan.*, anggota.nama as nama_anggota, anggota.id_anggota as kode_anggota')
             ->join('anggota', 'anggota.id = tagihan.id_anggota');

        if ($keyword !== '') {
            $this->groupStart()
                 ->like('anggota.nama', $keyword)
                 ->orLike('anggota.id_anggota', $keyword)
                 ->orLike('tagihan.judul', $keyword)
                 ->orLike('tagihan.order_id', $keyword)
                 ->groupEnd();
        }
        if ($status !== '')   $this->where('tagihan.status', $status);
        if ($periode !== '')  $this->like('tagihan.periode', $periode);

        $this->orderBy('tagihan.jatuh_tempo', 'DESC')->orderBy('tagihan.id', 'DESC');
        return $this->paginate($perPage);
    }

    public function statistik(): array
    {
        $this->refreshOverdue();
        $totalAnggota = (new AnggotaModel())->where('status', 'aktif')->countAllResults();
        $tagihanAktif = (new TagihanModel())->whereIn('status', ['unpaid', 'partial', 'overdue'])->countAllResults();
        $lunas        = (new TagihanModel())->where('status', 'paid')->countAllResults();
        $overdue      = (new TagihanModel())->where('status', 'overdue')->countAllResults();

        // Total pemasukan (terbayar)
        $totalTerbayar = (float) ($this->db->table('tagihan')
            ->selectSum('nominal_terbayar', 'total')
            ->get()->getRow()->total ?? 0);

        // Total tunggakan
        $totalTunggakan = (float) ($this->db->table('tagihan')
            ->select('SUM(nominal - nominal_terbayar) as total', false)
            ->get()->getRow()->total ?? 0);

        return [
            'total_anggota'   => $totalAnggota,
            'tagihan_aktif'   => $tagihanAktif,
            'lunas'           => $lunas,
            'overdue'         => $overdue,
            'total_terbayar'  => $totalTerbayar,
            'total_tunggakan' => $totalTunggakan,
        ];
    }

    public function getByAnggota(int $idAnggota): array
    {
        return $this->where('id_anggota', $idAnggota)
                    ->orderBy('jatuh_tempo', 'DESC')->orderBy('id', 'DESC')
                    ->findAll();
    }

    public function getBelumLunasByAnggota(int $idAnggota): array
    {
        return $this->where('id_anggota', $idAnggota)
                    ->whereIn('status', ['unpaid', 'partial', 'overdue'])
                    ->orderBy('jatuh_tempo', 'ASC')
                    ->findAll();
    }

    public function getWithAnggota(int $id): ?array
    {
        return $this->select('tagihan.*, anggota.nama as nama_anggota, anggota.id_anggota as kode_anggota, anggota.no_wa')
                    ->join('anggota', 'anggota.id = tagihan.id_anggota')
                    ->find($id);
    }

    public function tambahTerbayar(int $idTagihan, float $nominal): void
    {
        $nominal = round($nominal, 2);

        $this->db->table('tagihan')
            ->where('id', $idTagihan)
            ->set('nominal_terbayar', 'nominal_terbayar + ' . (float) $nominal, false)
            ->update();

        $t = $this->find($idTagihan);
        if (!$t) return;

        if ((float) $t['nominal_terbayar'] >= (float) $t['nominal']) {
            $status = 'paid';
        } elseif ((float) $t['nominal_terbayar'] > 0) {
            $status = 'partial';
        } else {
            $status = strtotime($t['jatuh_tempo']) < strtotime(date('Y-m-d'))
                ? 'overdue' : 'unpaid';
        }

        $this->update($idTagihan, ['status' => $status]);
    }

    // ============ CHART (MODUL 5) ============

    public function pemasukanBulanan(int $nBulan = 6): array
    {
        $start = date('Y-m-01', strtotime('-' . ($nBulan - 1) . ' months'));

        $rows = $this->select("DATE_FORMAT(created_at, '%Y-%m') as bulan,
                               SUM(nominal_terbayar) as terbayar,
                               SUM(nominal) as total")
                     ->where('created_at >=', $start)
                     ->groupBy('bulan')
                     ->orderBy('bulan', 'ASC')
                     ->findAll();

        $byBulan = [];
        foreach ($rows as $r) {
            $byBulan[$r['bulan']] = $r;
        }

        $labels = []; $terbayar = []; $total = [];
        for ($i = 0; $i < $nBulan; $i++) {
            $key = date('Y-m', strtotime('-' . ($nBulan - 1 - $i) . ' months'));
            $labels[]   = date('M Y', strtotime($key . '-01'));
            $terbayar[] = (float) ($byBulan[$key]['terbayar'] ?? 0);
            $total[]    = (float) ($byBulan[$key]['total']    ?? 0);
        }

        return ['labels' => $labels, 'terbayar' => $terbayar, 'total' => $total];
    }

    public function distribusiStatus(): array
    {
        $rows = $this->select('status, COUNT(*) as jumlah')
                     ->groupBy('status')
                     ->findAll();

        $result = ['unpaid' => 0, 'partial' => 0, 'paid' => 0, 'overdue' => 0];
        foreach ($rows as $r) {
            if (isset($result[$r['status']])) {
                $result[$r['status']] = (int) $r['jumlah'];
            }
        }
        return $result;
    }

    // ============ DASHBOARD INFO (BARU) ============

    /**
     * Tagihan yang akan jatuh tempo dalam N hari ke depan.
     */
    public function akanJatuhTempo(int $hariKe = 7, int $limit = 8): array
    {
        return $this->select('tagihan.*, anggota.nama as nama_anggota, anggota.id_anggota as kode_anggota')
                    ->join('anggota', 'anggota.id = tagihan.id_anggota')
                    ->whereIn('tagihan.status', ['unpaid', 'partial'])
                    ->where('tagihan.jatuh_tempo >=', date('Y-m-d'))
                    ->where('tagihan.jatuh_tempo <=', date('Y-m-d', strtotime("+{$hariKe} days")))
                    ->orderBy('tagihan.jatuh_tempo', 'ASC')
                    ->orderBy('tagihan.id', 'ASC')
                    ->findAll($limit);
    }

    /**
     * Top N anggota dengan tunggakan terbesar.
     */
    public function topTunggakan(int $limit = 5): array
    {
        return $this->db->table('tagihan t')
            ->select('a.id_anggota as kode, a.nama,
                      COUNT(t.id) as jumlah_tagihan,
                      SUM(t.nominal - t.nominal_terbayar) as total_tunggakan', false)
            ->join('anggota a', 'a.id = t.id_anggota')
            ->whereIn('t.status', ['unpaid', 'partial', 'overdue'])
            ->where('t.nominal > t.nominal_terbayar', null, false)
            ->groupBy('a.id')
            ->orderBy('total_tunggakan', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }
}