<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    private const EMAIL = 'perschon.t@gmail.com';

    /**
     * Legt genau einen Benutzer für Thomas Perschon an (Login fürs Dashboard).
     * Existiert die E-Mail bereits, passiert nichts.
     */
    public function up(): void
    {
        if (DB::table('users')->where('email', self::EMAIL)->exists()) {
            return;
        }

        DB::table('users')->insert([
            'name' => 'Thomas Perschon',
            'email' => self::EMAIL,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('users')->where('email', self::EMAIL)->delete();
    }
};
