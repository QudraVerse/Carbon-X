<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tokenable_id');
            $table->string('tokenable_type');
            $table->string('name');
            $table->text('token');
            $table->json('abilities')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
    
            // Add foreign key constraint if needed
            $table->foreign('tokenable_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('personal_access_tokens');
    }
    
};
