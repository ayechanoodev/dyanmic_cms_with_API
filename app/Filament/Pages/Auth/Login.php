<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;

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
}
