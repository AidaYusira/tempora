<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('exploration_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('item_type'); // 'culture', 'figure', 'era'
            $table->integer('item_id');
            $table->string('title'); // Menyimpan judul materi yang dibaca
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('exploration_histories'); }
};