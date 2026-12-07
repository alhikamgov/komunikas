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

        return [
            'total_anggota' => $totalAnggota,
            'tagihan_aktif' => $tagihanAktif,
            'lunas'         => $lunas,
            'overdue'       => $overdue,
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
}