<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_deadline_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('comment_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->unique(['document_id', 'comment_id', 'type'], 'deadline_notifications_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_deadline_notifications');
    }
};
