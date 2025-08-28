<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tally_sheets', function (Blueprint $table) {
            $table->id();
            $table->string('district_name');
            $table->string('district_code');
            $table->string('constituency')->nullable();
            $table->string('pdf_url');
            $table->string('local_file_path')->nullable();
            $table->boolean('downloaded')->default(false);
            $table->json('metadata')->nullable(); // Store additional data like file size, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tally_sheets');
    }
};
