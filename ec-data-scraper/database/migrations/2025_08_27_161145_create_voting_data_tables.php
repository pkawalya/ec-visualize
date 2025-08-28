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
        // Polling stations table
        Schema::create('polling_stations', function (Blueprint $table) {
            $table->id();
            $table->integer('election_year');
            $table->string('district');
            $table->string('constituency')->nullable();
            $table->string('sub_county')->nullable();
            $table->string('parish')->nullable();
            $table->string('station_name');
            $table->string('station_code')->nullable();
            $table->integer('registered_voters')->nullable();
            $table->integer('valid_votes')->nullable();
            $table->integer('invalid_votes')->nullable();
            $table->integer('total_votes')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['election_year', 'district']);
            $table->index(['constituency', 'sub_county']);
        });

        // Candidates table
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->integer('election_year');
            $table->string('candidate_name');
            $table->string('party')->nullable();
            $table->integer('position')->nullable(); // Final position in election
            $table->timestamps();

            $table->unique(['election_year', 'candidate_name']);
        });

        // Voting results table (detailed votes per candidate per station)
        Schema::create('voting_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('polling_station_id')->constrained()->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
            $table->integer('votes');
            $table->decimal('vote_percentage', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(['polling_station_id', 'candidate_id']);
            $table->index(['candidate_id', 'votes']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voting_results');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('polling_stations');
    }
};
