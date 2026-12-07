<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class BendaharaSeeder extends Seeder
{
    public function run()
    {
        // --- Bendahara ---
        $this->db->table('users')->insert([
            'nama'       => 'Bendahara Utama',
            'email'      => 'bendahara@kas.local',
            'password'   => password_hash('bendahara123', PASSWORD_BCRYPT),
            'role'       => 'bendahara',
            'aktif'      => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // --- Ketua (pengawas) ---
        $this->db->table('users')->insert([
            'nama'       => 'Ketua Organisasi',
            'email'      => 'ketua@kas.local',
            'password'   => password_hash('ketua123', PASSWORD_BCRYPT),
            'role'       => 'ketua',
            'aktif'      => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // --- 3 anggota contoh ---
        $anggota = [
            ['10000001', 'Ahmad Fauzi',  '1995-03-15', '6281234567890'],
            ['10000002', 'Budi Santoso', '1990-07-20', '6281234567891'],
            ['10000003', 'Citra Dewi',   '1998-12-05', '6281234567892'],
        ];
        foreach ($anggota as $a) {
            $this->db->table('anggota')->insert([
                'id_anggota'    => $a[0],
                'nama'          => $a[1],
                'tanggal_lahir' => $a[2],
                'no_wa'         => $a[3],
                'status'        => 'aktif',
                'created_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        // --- Pengaturan awal ---
        $this->db->table('pengaturan')->insertBatch([
            ['key' => 'nama_organisasi', 'value' => 'Organisasi Kas', 'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'logo',            'value' => '',                'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'wa_bendahara',    'value' => '6281234567890',   'updated_at' => date('Y-m-d H:i:s')],
            ['key' => 'wa_ketua',        'value' => '6281234567899',   'updated_at' => date('Y-m-d H:i:s')],
        ]);
    }
}