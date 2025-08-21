<?php

namespace App\Http\Controllers;

use Faker\Factory;

class FakerController extends Controller
{
    private $faker;

    public function __construct()
    {
        $this->faker = Factory::create('pt_BR');
    }

    public function user()
    {
        $gender = 'male';
        $faker = $this->faker;

        $response = 
        [
            'title' => $faker->title($gender),
            'titleMale' => $faker->titleMale(),
            'titleFemale' => $faker->titleFemale(),
            'suffix' => $faker->suffix(),
            'name' => $faker->name($gender),
            'firstName' => $faker->firstName($gender),
            'firstNameMale' => $faker->firstNameMale(),
            'lastName' => $faker->lastName(),
            'realText' => $faker->realText($maxNbChars = 200, $indexSize = 2),
            'realTextBetween' => $faker->realTextBetween($minNbChars = 160, $maxNbChars = 200)
        ];

        return $response;
    }

}
