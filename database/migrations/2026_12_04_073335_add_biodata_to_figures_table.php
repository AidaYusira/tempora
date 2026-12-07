<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('figures', function (Blueprint $table) {
            $table->string('birth_place')->nullable()->after('name');
            $table->string('father_name')->nullable()->after('birth_place');
            $table->string('mother_name')->nullable()->after('father_name');
            $table->string('title')->nullable()->after('mother_name'); // Gelar (misal: Pahlawan Nasional)
        });
    }

    public function down(): void
    {
        Schema::table('figures', function (Blueprint $table) {
            $table->dropColumn(['birth_place', 'father_name', 'mother_name', 'title']);
        });
    }
};