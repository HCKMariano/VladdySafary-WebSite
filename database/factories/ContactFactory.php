<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'person_name' => "Aqui vai o nome da pessoa",
            'person_number' => "+244 999 999 999",
            'person_email' => "exemplo@pessoa.dominio",

            'partner_name' => "Aqui vai o nome do parceiro",
            'partner_number' => "+244 999 999 999",
            'partner_email' => "exemplo@parceiro.dominio",

            'bookup_name' => "Aqui vai o nome da reserva",
            'bookup_number' => "+244 999 999 999",
            'bookup_email' => "exemplo@reserva.dominio",

            'supplier_name' => "Aqui vai o nome do fornecedor",
            'supplier_number' => "+244 999 999 999",
            'supplier_email' => "exemplo@fornecedor.dominio",

            'emergency_number' => "+244 999 999 999",
            'human_resourcer_phone_number' => "+244 999 999 999",
            'company_address' => "Aqui vai o endereço da empresa",
            'time_table' => "Aqui vai o horário de funcionamento da empresa"
        ];
    }
}
