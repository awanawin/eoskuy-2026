<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout; // <- Import class Attribute ini

class LoginClient extends Component
{
    public $email, $password;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();
            return redirect()->to('/');
        }

        $this->addError('email', 'Email atau kata sandi yang Anda masukkan salah.');
    }

    #[Layout('welcome')] // <- Taruh attribute ini tepat di atas render
    public function render()
    {
        return view('livewire.auth.login-client'); // <- Lepas ->layout() nya di sini
    }
}