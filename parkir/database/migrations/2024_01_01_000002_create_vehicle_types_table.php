<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vehicle__types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->enum('jenis', ['motorcycle', 'car', 'other']);
            $table->integer('menit_pertama');
            $table->integer('menit_berikutnya');
            $table->integer('max_perhari');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('vehicle__types'); }
};
