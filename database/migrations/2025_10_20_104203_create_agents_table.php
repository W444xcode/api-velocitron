<?php

use Illuminate\{
    Database\Migrations\Migration,
    Database\Schema\Blueprint,
    Support\Facades\Schema
};

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id('agentId');
            $table->foreignId('user_id')
            ->nullable()
            ->constrained('users')
            ->cascadeOnUpdate()
            ->restrictOnDelete();
            $table->unsignedBigInteger('region_id');
            $table->string('agentCode', 20);
            $table->string('name', 75);
            $table->string('phone', 20);
            $table->string('institution', 75);
            $table->string('experienceProm', 75)->nullable(true);
            $table->tinyInteger('religion')->nullable(true);
            $table->tinyInteger('gender')->nullable(true);
            $table->date('birth_date')->nullable(true);
            $table->string('birth_place', 75)->nullable(true);
            $table->text('target');
            $table->text('address')->nullable(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
