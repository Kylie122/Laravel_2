<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $this->seedUser('Test User', 'test@example.com', 'user', 'SEED_USER_PASSWORD');
        $this->seedUser('Admin', 'admin@campushub.test', 'admin', 'SEED_ADMIN_PASSWORD');
    }

    private function seedUser(string $name, string $email, string $role, string $envKey): void
    {
        $user = User::firstOrNew(['email' => $email]);

        // Re-running db:seed must not crash or overwrite an existing account
        if ($user->exists) {
            return;
        }

        $generated = false;
        $password = env($envKey);

        if (!$password) {
            // Local/testing: "password". Production: random, printed once below.
            $generated = app()->isProduction();
            $password = $generated ? Str::random(20) : 'password';
        }

        $user->forceFill([
            'name' => $name,
            'role' => $role,
            'email_verified_at' => now(),
            'password' => $password, // the "hashed" cast in User hashes it
        ])->save();

        if ($generated) {
            $this->command?->warn("{$email} password: {$password}");
        }
    }
}
