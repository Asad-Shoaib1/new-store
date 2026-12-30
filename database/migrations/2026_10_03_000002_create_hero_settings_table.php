<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_settings', function (Blueprint $table) {
            $table->id();
            $table->text('video_url')->nullable();
            $table->text('poster_url')->nullable();
            $table->boolean('enabled')->default(true);
            $table->unsignedInteger('height')->default(50);
            $table->timestamps();
        });
        DB::table('hero_settings')->insert([
            'id' => 1,
            'video_url' => '/media/hero/handbags-4k.mp4',
            'poster_url' => '/media/hero/handbags-poster.jpg',
            'enabled' => true,
            'height' => 50,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_settings');
    }
};
