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
        Schema::create('email_queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_id')->constrained()->onDelete('cascade');
            $table->string('subscriber_email');
            $table->enum('status', ['pending', 'processing', 'sent', 'failed'])->default('pending');
            $table->tinyInteger('attempts')->default(0);
            $table->text('error_message')->nullable();
            // $table->timestamp('processed_at')->nullable();
            // $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            // $table->unique(['newsletter_id', 'subscriber_id']);
            $table->index(['newsletter_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_queues');
    }
};
