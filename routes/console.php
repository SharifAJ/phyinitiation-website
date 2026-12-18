<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:promote {email}', function (): int {
    $user = User::query()->where('email', $this->argument('email'))->firstOrFail();

    if (! $this->confirm("Grant administrator access to {$user->email}?")) {
        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info("Administrator access granted to {$user->email}.");

    return 0;
})->purpose('Grant administrator access to an existing student account');
