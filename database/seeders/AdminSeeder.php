<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Creates the single admin account. Credentials come from ADMIN_EMAIL / ADMIN_PASSWORD.
 * With no password set, a random one is generated and printed once; it is never stored in plain text.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@giantanugerah.test');
        $password = env('ADMIN_PASSWORD');
        $generated = false;

        if (! $password) {
            $password = Str::password(20, symbols: false);
            $generated = true;
        }

        if (strlen($password) < 12) {
            throw new \RuntimeException('ADMIN_PASSWORD must be at least 12 characters.');
        }

        $user = User::query()->where('is_admin', true)->first() ?? new User();
        $user->name = 'Admin';
        $user->email = $email;
        $user->password = $password;
        $user->is_admin = true;
        $user->save();

        if ($generated && $this->command) {
            $this->command->warn("Admin login: {$email}");
            $this->command->warn("Generated password (shown once): {$password}");
        }
    }
}
