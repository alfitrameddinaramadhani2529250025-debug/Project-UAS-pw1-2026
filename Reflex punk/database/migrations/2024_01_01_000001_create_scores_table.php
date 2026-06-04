<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * MySQL / MariaDB — tabel scores untuk Reflex Punk
     * Jalankan: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();                                            // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();                                  // NULL jika player guest
            $table->string('player_name', 50);                     // VARCHAR(50)
            $table->unsignedInteger('score')->default(0);           // INT UNSIGNED — skor utama
            $table->unsignedSmallInteger('level')->default(1);      // SMALLINT UNSIGNED
            $table->unsignedSmallInteger('combo_max')->default(0);  // combo terpanjang
            $table->unsignedTinyInteger('accuracy')->default(0);    // 0–100 persen
            $table->unsignedSmallInteger('duration_seconds')
                  ->default(0);                                     // lama bermain (detik)
            $table->enum('difficulty', ['easy','normal','hard','punk'])
                  ->default('normal');

            $table->timestamps();                                    // created_at & updated_at

            // Index untuk query leaderboard cepat
            $table->index(['difficulty', 'score'], 'idx_difficulty_score');
            $table->index('score',                 'idx_score');
            $table->index('created_at',            'idx_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
