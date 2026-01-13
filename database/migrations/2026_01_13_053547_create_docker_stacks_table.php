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
        Schema::create('docker_stacks', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('label');
            $table->string('value')->unique();
            $table->string('image');
            $table->json('tags');
            $table->json('env_keys')->nullable();
            $table->integer('default_port')->default(80);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('docker_stacks');
    }
};
