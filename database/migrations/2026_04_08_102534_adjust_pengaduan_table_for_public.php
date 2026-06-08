<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AdjustPengaduanTableForPublic extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
    // Menggunakan RAW SQL agar tidak perlu Doctrine DBAL
    // Kita buat semua kolom identitas menjadi NULLABLE
    DB::statement('ALTER TABLE pengaduans MODIFY user_nik VARCHAR(255) NULL');
    DB::statement('ALTER TABLE pengaduans MODIFY name VARCHAR(255) NULL');
    DB::statement('ALTER TABLE pengaduans MODIFY user_id INT NULL');

    Schema::table('pengaduans', function (Blueprint $table) {
        // Karena kolom 'name' sudah ada di screenshot lo, 
        // kita tidak perlu tambah 'nama_pelapor' lagi. 
        // Kita pakai saja kolom 'name' yang sudah ada itu.
    });
}

public function down()
{
    DB::statement('ALTER TABLE pengaduan MODIFY nik VARCHAR(16) NOT NULL');
    
    Schema::table('pengaduan', function (Blueprint $table) {
        $table->dropColumn('nama_pelapor');
    });
}
}
