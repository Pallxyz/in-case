<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // Hari berulang (1 = Senin ... 7 = Minggu), mis. [1, 3, 5]. Kosong = tidak berulang.
            $table->json('weekdays')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('weekdays');
        });
    }
};