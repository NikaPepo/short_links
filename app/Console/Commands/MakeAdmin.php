<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

#[Signature('make:admin')]
#[Description('Create a new admin user, or update the existing admin\'s email and password.')]
class MakeAdmin extends Command
{
    public function handle(): int
    {
        $email = $this->ask('Admin email', 'admin@example.com');
        $password = $this->secret('Password (min 8 chars)');

        $validator = Validator::make(
            ['email' => $email, 'password' => $password],
            ['email' => ['required', 'email:rfc', 'max:255'], 'password' => ['required', 'string', 'min:8']]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::INVALID;
        }

        $existingAdmin = User::where('is_admin', true)->first();

        if ($existingAdmin) {
            $this->warn("Admin already exists: {$existingAdmin->email}");

            if (! $this->confirm('Update email and password?', default: false)) {
                $this->info('Cancelled.');

                return self::SUCCESS;
            }

            $existingAdmin->forceFill([
                'email' => $email,
                'password' => Hash::make($password),
            ])->save();

            $this->info("Admin updated: {$existingAdmin->email}");

            return self::SUCCESS;
        }

        User::create([
            'name' => 'Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        $this->info("Admin created: {$email}");

        return self::SUCCESS;
    }
}
