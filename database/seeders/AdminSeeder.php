<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $akun = [
            [
                'name'     => 'Admin PMB STT Pati',
                'email'    => 'admin@sttpati.ac.id',
                'password' => 'AdminPMB2026!',
                'no_hp'    => '08971329888',
            ],
            [
                'name'     => 'Panitia PMB STT Pati',
                'email'    => 'panitia@sttpati.ac.id',
                'password' => 'PanitiaPMB2026!',
                'no_hp'    => '08971329889',
            ],
        ];

        foreach ($akun as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'password' => Hash::make($data['password']),
                    'no_hp'    => $data['no_hp'],
                    'role'     => 'admin',
                ]
            );
        }
    }
}
