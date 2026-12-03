<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class aboutSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('abouts')->insert([
            [
                'blog_id'    => 1,
                'thumbnail'  => null,
                'nama'       => 'Budi Santoso',
                'jurusan'    => 'Teknik Informatika',
                'institusi'  => 'Universitas Hasanuddin',
                'email'      => 'budi@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'blog_id'    => 1,
                'thumbnail'  => null,
                'nama'       => 'Siti Aminah',
                'jurusan'    => 'Sistem Informasi',
                'institusi'  => 'Universitas Negeri Makassar',
                'email'      => 'siti@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}