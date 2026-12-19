<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('time', 5); // HH:MM in Ortszeit (Europe/Vienna)
            $table->unsignedSmallInteger('guests');
            $table->string('name');
            $table->string('email');
            $table->string('phone', 40);
            $table->text('message')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->string('source', 20)->default('web'); // web | phone | walk_in
            $table->text('status_note')->nullable(); // z. B. Ablehnungsgrund – geht in Meilenstein 2 per Mail an den Gast
            $table->text('internal_note')->nullable(); // nur für das Team sichtbar
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();

            $table->index(['date', 'time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
