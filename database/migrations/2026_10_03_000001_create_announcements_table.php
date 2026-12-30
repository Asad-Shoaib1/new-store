<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->text('message');
            $table->boolean('enabled')->default(true);
            $table->unsignedInteger('duration')->default(25);
            $table->timestamps();
        });

        DB::table('announcements')->insert([
            'id' => 1,
            'message' => 'Discover abayas, bags, bean bags & accessories at Vellora',
            'enabled' => true,
            'duration' => 25,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
