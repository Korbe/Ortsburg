<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_events', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10); // view | section | click
            $table->string('target', 60);
            $table->string('visitor', 16)->index(); // Tages-Kennung, keine IP-Adresse
            $table->string('referrer', 120)->nullable(); // nur die Domain
            $table->string('device', 20);
            $table->string('browser', 30);
            $table->string('os', 20);
            $table->string('language', 5)->nullable();
            $table->dateTime('occurred_at')->index(); // auf die volle Stunde gerundet

            $table->index(['type', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_events');
    }
};
