<?php

namespace Tests\App\Http\Controllers;

use Tests\TestCase;
use App\Http\Controllers\FakerController;

# php artisan test --filter=FakerControllerTest::test_user

class FakerControllerTest extends TestCase
{
   public function test_user() {
    $controller = new FakerController;
    $user = $controller->user();
    $this->assertIsArray($user, "Úsuario deveria ser um array!");
    $this->assertNotNull($user['title']);
    //dump($user);
    $this->assertCount(11, "Úsuario não tem a quantidade devida de posições do array");
   }

   public function test_user_not_int() {
    $controller = new FakerController;
    $user = $controller->user();
    $this->assertFalse(is_int($user), "Úsuario é inteiro!");
   }
}
