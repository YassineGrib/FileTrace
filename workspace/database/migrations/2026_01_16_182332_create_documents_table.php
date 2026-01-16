<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('title');

            // Classification
            $table->foreignId('company_id')->constrained();
            $table->foreignId('subsidiary_id')->nullable()->constrained();

            // Correspondents
            $table->string('sender')->nullable();
            $table->string('recipient')->nullable();

            // Correspondence Details
            $table->string('correspondence_number')->nullable();
            $table->date('correspondence_date')->nullable();
            $table->date('registration_date')->nullable();

            // Classification Details
            $table->string('document_type'); // Incoming, Outgoing, Internal, etc.
            $table->string('language')->default('en');
            $table->string('confidentiality_level')->default('normal');

            // Additional Metadata
            $table->boolean('has_stamp')->default(false);
            $table->text('keywords')->nullable();
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->string('physical_location')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
