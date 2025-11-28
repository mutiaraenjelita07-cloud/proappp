<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->dropProductsTable();
    }

    public function down(): void
    {
        // Jika ingin mengembalikan tabel, bisa kosong atau buat kembali
    }

    private function dropProductsTable(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('products');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
