<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'admin:make
                            {--name= : Admin ismi}
                            {--email= : Admin email}
                            {--password= : Admin paroli}
                            {--role=super_admin : super_admin yoki operator}';

    protected $description = 'Yangi admin yaratish';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Ism');
        $email = $this->option('email') ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Parol');
        $role = $this->option('role');

        if (! in_array($role, [Admin::ROLE_SUPER_ADMIN, Admin::ROLE_OPERATOR], true)) {
            $this->error('role faqat super_admin yoki operator bo\'lishi kerak.');

            return self::FAILURE;
        }

        if (Admin::where('email', $email)->exists()) {
            $this->error("Bu email allaqachon mavjud: {$email}");

            return self::FAILURE;
        }

        Admin::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        $this->info("Hisob yaratildi ({$role}): {$name} <{$email}>");

        return self::SUCCESS;
    }
}
