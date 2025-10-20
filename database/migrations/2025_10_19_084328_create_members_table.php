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
        Schema::create('members', function (Blueprint $table) {
            $table->id('memberId');
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->unsignedBigInteger('region_id');
            $table->string('memberCode', 20);
            $table->string('referenceCode', 20)->nullable(true);
            $table->string('name', 75);
            
            $table->tinyInteger('age');
            $table->tinyInteger('program');
            $table->tinyInteger('intLearning');                 
            $table->tinyInteger('gender')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_place', 75)->nullable();                 
            $table->tinyInteger('religion')->nullable();                                
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();           

            $table->timestamp('registered_at')->useCurrent();
            $table->timestamps();   
        
            $table->foreign('region_id')
                ->references('regionId')
                ->on('regions')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
