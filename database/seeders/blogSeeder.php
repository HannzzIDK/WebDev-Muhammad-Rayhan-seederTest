<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('blogs')->insert([
            [
                'thumbnail'  => null,
                'title'      => 'Blog Pertama',
                'content'    => 'Ini isi blog pertama.',
                'created_at' => now(),
            ],
            [
                'thumbnail'  => null,
                'title'      => 'Blog Kedua',
                'content'    => 'Ini isi blog kedua.',
                'created_at' => now(),
            ],
        ]);
    }
}