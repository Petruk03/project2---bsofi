<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
if (!Schema::hasTable('products')) {
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('category');
        $table->decimal('price', 10, 2);
        $table->text('description');
        $table->string('image')->nullable();
        $table->timestamps();
    });
} else {
    // Perbarui skema jika perlu (opsional)
    Schema::table('products', function (Blueprint $table) {
        $table->string('name')->change();
        $table->string('category')->change();
        $table->decimal('price', 10, 2)->change();
        $table->text('description')->change();
        $table->string('image')->nullable()->change();
    });
}([
                [
                    'name' => 'Pupuk Organik Hijau',
                    'category' => 'Pupuk Organik',
                    'price' => 50000.00,
                    'description' => 'Pupuk alami berbahan dasar kompos yang kaya akan nutrisi untuk tanaman sayuran.',
                    'image' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Pupuk Kimia NPK 15-15-15',
                    'category' => 'Pupuk Kimia',
                    'price' => 75000.00,
                    'description' => 'Pupuk kimia seimbang dengan rasio nitrogen, fosfor, dan kalium untuk pertumbuhan optimal.',
                    'image' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Pupuk Cair Mikro',
                    'category' => 'Pupuk Cair',
                    'price' => 30000.00,
                    'description' => 'Pupuk cair yang mengandung mikroelemen untuk meningkatkan kesehatan tanaman.',
                    'image' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    