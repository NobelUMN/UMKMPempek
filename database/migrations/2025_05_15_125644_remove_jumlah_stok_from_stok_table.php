<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('stok', 'jumlah_stok')) {
            Schema::table('stok', function (Blueprint $table) {
                $table->dropColumn('jumlah_stok');
            });
        }
    }

    public function down(): void
    {
        Schema::table('stok', function (Blueprint $table) {
            $table->integer('jumlah_stok')->nullable(); // or original type
        });
    }
};
