<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateUserCommand extends Command
{
    protected $signature = 'app:create-user
                            {--name= : User display name}
                            {--email= : Login email}
                            {--role= : admin or kasir}
                            {--generate-password : Generate and display a random password}';

    protected $description = 'Create an admin or cashier account';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama pengguna');
        $email = $this->option('email') ?: $this->ask('Email');
        $role = $this->option('role') ?: $this->choice('Role pengguna', ['admin', 'kasir'], 'kasir');
        $password = $this->option('generate-password')
            ? bin2hex(random_bytes(16))
            : $this->secret('Kata sandi (minimal 8 karakter)');
        $passwordConfirmation = $this->option('generate-password')
            ? $password
            : $this->secret('Ulangi kata sandi');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,kasir',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if (!is_string($passwordConfirmation) || !hash_equals($password, $passwordConfirmation)) {
            $this->error('Konfirmasi kata sandi tidak cocok.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'password' => $password,
        ]);

        $this->info("Akun {$role} berhasil dibuat.");
        if ($this->option('generate-password')) {
            $this->line("Email: {$email}");
            $this->line("Kata sandi: {$password}");
        }

        return self::SUCCESS;
    }
}
