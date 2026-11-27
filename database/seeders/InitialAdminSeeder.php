<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) env('INITIAL_ADMIN_NAME'));
        $email = strtolower(trim((string) env('INITIAL_ADMIN_EMAIL')));
        $password = (string) env('INITIAL_ADMIN_PASSWORD');

        // Require credentials from the private .env file.
        if ($name === '' || $email === '' || $password === '') {
            throw new RuntimeException(
                'Initial administrator credentials are missing from .env.'
            );
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Invalid administrator email.');
        }

        // Require a strong initial password.
        $strongPassword =
            strlen($password) >= 16 &&
            preg_match('/[A-Z]/', $password) &&
            preg_match('/[a-z]/', $password) &&
            preg_match('/[0-9]/', $password) &&
            preg_match('/[^A-Za-z0-9]/', $password);

        if (!$strongPassword) {
            throw new RuntimeException(
                'Administrator password must have at least 16 characters, including uppercase, lowercase, numbers, and symbols.'
            );
        }

        // Do not overwrite or promote an existing account.
        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            if ($existingUser->role !== 'admin') {
                throw new RuntimeException(
                    'This email already belongs to a non-admin account. Use another authorized email.'
                );
            }

            $this->command->info(
                'Initial administrator already exists. No changes made.'
            );

            return;
        }

        $admin = new User();
        $admin->name = $name;
        $admin->email = $email;
        $admin->password = $password;
        $admin->role = 'admin';
        $admin->save();

        $this->command->info(
            'Initial government system administrator created successfully.'
        );
    }
}
