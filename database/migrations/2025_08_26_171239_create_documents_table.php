<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type');
            $table->unsignedBigInteger('file_size');
            $table->string('document_type'); // rsbsa_form, interview_notes, etc.
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('beneficiary_id')->nullable()->constrained('beneficiary_details')->nullOnDelete();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // INDEXES
            $table->index(['document_type']);
            $table->index(['user_id']);
            $table->index(['beneficiary_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};