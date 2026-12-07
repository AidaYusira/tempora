<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('figures', function (Blueprint $table) {
            $table->string('spouse_name')->nullable()->after('mother_name');
            $table->string('children_names')->nullable()->after('spouse_name');
        });
    }
    public function down(): void {
        Schema::table('figures', function (Blueprint $table) {
            $table->dropColumn(['spouse_name', 'children_names']);
        });
    }
};