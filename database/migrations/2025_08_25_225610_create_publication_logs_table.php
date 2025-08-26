<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('publication_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->string('platform'); // twitter, linkedin, reddit
            $table->enum('status', ['success', 'failed', 'pending']);
            $table->string('platform_post_id')->nullable();
            $table->text('response_data')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('attempted_at');
            $table->timestamps();

            $table->index(['post_id', 'platform']);
            $table->index(['status', 'attempted_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('publication_logs');
    }
};
