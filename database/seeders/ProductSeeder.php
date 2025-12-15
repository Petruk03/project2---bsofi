<?php

  namespace Database\Seeders;

  use App\Models\Product;
  use Illuminate\Database\Seeder;

  class ProductSeeder extends Seeder
  {
      public function run()
      {
          Product::create([
              'name' => 'Pupuk Organik Hijau',
              'category' => 'Pupuk Organik',
              'price' => 50000,
              'description' => 'Pupuk alami berbahan dasar kompos yang kaya akan nutrisi untuk tanaman sayuran.',
          ]);

          Product::create([
              'name' => 'Pupuk Kimia NPK 15-15-15',
              'category' => 'Pupuk Kimia',
              'price' => 75000,
              'description' => 'Pupuk kimia seimbang dengan rasio nitrogen, fosfor, dan kalium untuk pertumbuhan optimal.',
          ]);

          Product::create([
              'name' => 'Pupuk Cair Mikro',
              'category' => 'Pupuk Cair',
              'price' => 30000,
              'description' => 'Pupuk cair yang mengandung mikroelemen untuk meningkatkan kesehatan tanaman.',
          ]);
      }
  }
