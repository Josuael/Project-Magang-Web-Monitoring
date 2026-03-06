<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // List user yang mau lu seed
        $users = [
            [
                'login_id'  => 'admin-1',
                'password'  => '654321',
                'nama'      => 'Administrator',
                'inisial'   => 'ADM',
                'posisi_id' => 'IT',
                'versi'     => null,          // null => default 1606.21.4
                'role'      => 'admin',
                'su'        => true,
            ],
            [
                'login_id'  => 'advent',
                'password'  => '654321',
                'nama'      => 'Adventius',
                'inisial'   => 'ADV',
                'posisi_id' => 'IT',
                'versi'     => '1606.21.4',
                'role'      => 'internal',
                'su'        => false,
            ],
            [
                'login_id'  => 'josua',
                'password'  => '654321',
                'nama'      => 'Joshua EL',
                'inisial'   => 'JEL',
                'posisi_id' => 'IT',
                'versi'     => null,
                'role'      => 'internal',
                'su'        => false,
            ],
        ];

        foreach ($users as $u) {
            $versi = $u['versi'] ?: '1606.21.4';
            $su = !empty($u['su']) ? 1 : 0;

            // Cegah double insert (cek by LoginID decrypted)
            $exists = DB::selectOne("
                SELECT TOP 1 1 AS x
                FROM dbo.M_User
                WHERE dbo.fcDecrypt(LoginID) = ?
            ", [$u['login_id']]);

            if ($exists) {
                // kalau udah ada, skip
                continue;
            }

            DB::insert("
                INSERT INTO dbo.M_User (LoginID, Passwordd, Nama, Inisial, PosisiID, Versi, Role, Su)
                VALUES (dbo.fcEncrypt(?), dbo.fcEncrypt(?), ?, ?, ?, ?, ?, ?)
            ", [
                $u['login_id'],
                $u['password'],
                $u['nama'] ?? null,
                $u['inisial'],
                $u['posisi_id'],
                $versi,
                $u['role'],
                $su,
            ]);
        }
    }
}