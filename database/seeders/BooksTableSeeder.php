<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BooksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Book 1',
                'author' => 'Author 1',
                'description' => 'Description for Book 1',
            ],
            [
                'title' => 'Book 2',
                'author' => 'Author 2',
                'description' => 'Description for Book 2',
            ],
            [
                'title' => 'Book 3',
                'author' => 'Author 3',
                'description' => 'Description for Book 3',
            ],
            [
                'title' => 'Book 4',
                'author' => 'Author 4',
                'description' => 'Description for Book 4',
            ],
            [
                'title' => 'Book 5',
                'author' => 'Author 5',
                'description' => 'Description for Book 5',
            ]
        ]);
    }
}
