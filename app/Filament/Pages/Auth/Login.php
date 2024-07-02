<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    public function mount(): void
    {
        parent::mount();
        if (app()->environment('local')) {
            $this->form->fill([
                'email'    => 'admin@gmail.com',
                'password' => 'password',
                'remember' => true,
            ]);
        }
    }

    public function getHeading(): string|Htmlable
    {
        return __('Admin Login');
    }
}
