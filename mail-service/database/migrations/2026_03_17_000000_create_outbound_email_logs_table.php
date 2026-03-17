<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outbound_email_logs', function (Blueprint $table): void {
            $table->id();
            $table->uuid('event_id')->index();
            $table->string('template', 120);
            $table->string('recipient_email');
            $table->string('status', 30);
            $table->json('meta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outbound_email_logs');
    }
};
