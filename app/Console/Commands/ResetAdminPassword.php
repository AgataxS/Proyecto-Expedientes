<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    protected $signature = 'admin:reset-password {email?}';

    protected $description = 'Resetear la password del administrador desde la terminal';

    public function handle(): int
    {
        $email = $this->argument('email') ?? env('ADMIN_EMAIL', 'admin@admin.com');

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("No se encontro un usuario con el correo: {$email}");
            return 1;
        }

        $this->info("Usuario encontrado: {$user->name} ({$user->email})");
        $this->info("Roles: " . $user->getRoleNames()->implode(', '));

        $password = $this->secret('Ingrese la nueva password (minimo 8 caracteres)');

        if (strlen($password) < 8) {
            $this->error('La password debe tener al menos 8 caracteres.');
            return 1;
        }

        $confirm = $this->secret('Confirme la nueva password');

        if ($password !== $confirm) {
            $this->error('Las passwords no coinciden.');
            return 1;
        }

        $user->update(['password' => Hash::make($password)]);

        $this->info('Password actualizada correctamente.');

        return 0;
    }
}
