<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $password = password_hash('simkel2026', PASSWORD_BCRYPT);
        $now = date('Y-m-d H:i:s');

        $accounts = [
            [
                'role_id' => 1, 'name' => 'Drs. Bambang Hartono', 'email' => 'lurah@mekarsari.test',
                'password' => $password, 'kelurahan_id' => 1, 'kampung_id' => null, 'rw_id' => null, 'rt_id' => null,
                'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'role_id' => 2, 'name' => 'H. Asep Saepudin', 'email' => 'melati@mekarsari.test',
                'password' => $password, 'kelurahan_id' => null, 'kampung_id' => 1, 'rw_id' => null, 'rt_id' => null,
                'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'role_id' => 3, 'name' => 'Dedi Kurniawan', 'email' => 'rw01@mekarsari.test',
                'password' => $password, 'kelurahan_id' => null, 'kampung_id' => null, 'rw_id' => 1, 'rt_id' => null,
                'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'role_id' => 4, 'name' => 'Rudi Hermawan', 'email' => 'rt01@mekarsari.test',
                'password' => $password, 'kelurahan_id' => null, 'kampung_id' => null, 'rw_id' => null, 'rt_id' => 1,
                'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
        ];

        $this->db->table('users')->ignore(true)->insertBatch($accounts);
    }
}
