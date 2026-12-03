<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->string('timezone')->default('UTC');
        });

        DB::table('cities')->where('name', 'Buenos Aires')->update([
            'timezone' => 'America/Argentina/Buenos_Aires',
        ]);

        DB::table('cities')->where('name', 'New York')->update([
            'timezone' => 'America/New_York',
        ]);

        DB::table('cities')->where('name', 'Lisbon')->update([
            'timezone' => 'Europe/Lisbon',
        ]);
    }

    public function down(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropColumn('timezone');
        });
    }
};
