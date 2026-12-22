<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('catalog:user {email} {role}', function () {
    $email = $this->argument('email');
    $role = $this->argument('role');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ['editor', 'viewer'], true)) {
        $this->error('Вкажіть коректну адресу та роль editor або viewer.');
        return 1;
    }

    $password = $this->secret('Пароль (щонайменше 12 символів)');
    if (!is_string($password) || strlen($password) < 12) {
        $this->error('Пароль має містити щонайменше 12 символів.');
        return 1;
    }

    $user = \App\Models\User::firstOrNew(['email' => $email]);
    $user->name = $email;
    $user->role = $role;
    $user->password = \Illuminate\Support\Facades\Hash::make($password);
    $user->save();
    $this->info('Обліковий запис збережено.');
    return 0;
})->purpose('Створити локальний обліковий запис каталогу');
