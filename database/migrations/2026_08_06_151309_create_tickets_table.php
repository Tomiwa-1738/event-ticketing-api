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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
             // Nullable + unique: nullable because we assign the hash right
             // after the row (and its auto-increment ID) exists; MySQL/Postgres
             // both allow multiple NULLs under a unique index, so this never
             // collides while the hash is briefly empty mid-transaction.
            $table->string('signed_hash', 512)->nullable()->unique();
            $table->enum('status', ['pending', 'valid', 'used', 'cancelled'])->default('valid');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();

            // One ticket per user per event.
            $table->unique(['event_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
