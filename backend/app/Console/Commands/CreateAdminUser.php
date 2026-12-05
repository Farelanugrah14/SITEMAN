<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:create-admin-user')]
#[Description('Create a SI-TEMAN administrator account')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $name = trim((string) $this->ask('Nama pengelola'));
        $username = strtolower(trim((string) $this->ask('Username')));
        $email = strtolower(trim((string) $this->ask('Email')));
        $password = (string) $this->secret('Kata sandi (minimal 8 karakter)');
        $passwordConfirmation = (string) $this->secret('Ulangi kata sandi');

        if ($name === '' || ! preg_match('/^[a-z0-9._-]{3,30}$/', $username) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Nama, username (3–30 karakter: huruf, angka, titik, garis bawah, atau tanda hubung), dan email yang valid wajib diisi.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('Akun dengan email tersebut sudah ada.');

            return self::FAILURE;
        }

        if (User::query()->where('username', $username)->exists()) {
            $this->error('Username tersebut sudah digunakan.');

            return self::FAILURE;
        }

        if (strlen($password) < 8 || $password !== $passwordConfirmation) {
            $this->error('Kata sandi harus minimal 8 karakter dan harus sama saat diulang.');

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $password,
        ]);

        $this->info('Akun pengelola berhasil dibuat.');

        return self::SUCCESS;
    }
}
