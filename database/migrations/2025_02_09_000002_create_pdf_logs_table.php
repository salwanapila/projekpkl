<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pdf_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('single'); // single | all
            $table->foreignId('pengaliran_id')->nullable()->constrained('pengalirans')->nullOnDelete();
            $table->string('user_identifier')->nullable();
            $table->timestamp('printed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pdf_logs');
    }
};
