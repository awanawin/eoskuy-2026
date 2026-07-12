<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Layout; // <- Import class Attribute ini

class RegisterClient extends Component
{
    public $name, $email, $password, $password_confirmation;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ];

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'client', // Otomatis diset sebagai Klien
        ]);

        Auth::login($user);

        return redirect()->to('/');
    }

    #[Layout('welcome')] // <- Taruh attribute ini tepat di atas render
    public function render()
    {
        return view('livewire.auth.register-client'); // <- Lepas ->layout() nya di sini
    }
}