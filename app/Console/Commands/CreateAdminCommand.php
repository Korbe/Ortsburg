<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Legt einen Dashboard-Zugang an bzw. setzt dessen Passwort neu.
 *   php artisan ortsburg:admin
 */
class CreateAdminCommand extends Command
{
    protected $signature = 'ortsburg:admin {--email=} {--name=}';

    protected $description = 'Dashboard-Zugang für das Gasthaus-Team anlegen oder Passwort zurücksetzen';

    public function handle(): int
    {
        $email = $this->option('email') ?: text('E-Mail-Adresse', required: true, validate: ['email' => 'email']);
        $name = $this->option('name') ?: text('Name', default: 'Thomas Perschon', required: true);
        $pw = password('Passwort (mind. 10 Zeichen)', required: true, validate: ['password' => 'min:10']);

        Validator::make(['email' => $email], ['email' => 'email'])->validate();

        $user = User::updateOrCreate(['email' => mb_strtolower($email)], ['name' => $name, 'password' => $pw]);

        $this->components->info(($user->wasRecentlyCreated ? 'Zugang angelegt' : 'Passwort aktualisiert').": {$user->email}");

        return self::SUCCESS;
    }
}
