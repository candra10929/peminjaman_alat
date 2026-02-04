<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tool_id')
                  ->constrained('tools')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete(); // peminjam

            $table->foreignId('approved_by')
                  ->nullable()
                  ->references('id')
                  ->on('users');

            $table->date('loan_date');
            $table->date('return_date')->nullable();

            $table->enum('status', ['dipinjam', 'dikembalikan', 'ditolak']);
            $table->integer('fine')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
