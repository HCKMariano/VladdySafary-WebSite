<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        return [
            'name' => 'admin',
            'email' => 'hm@admin.com',
            'phone' => '+244999999999',
            'province' => 'Qual é a tua província?',
            'neighborhood' => 'Qual é o teu bairro?',
            'address' => 'Qual é o teu endereço atual?',
            'images' => 'Sem Foto',
            'level' => 'Administrator',
            'email_verified_at' => now(),
            'password' => bcrypt('t;jfN=2z7DIh'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
