<?php

use Faker\Generator as Faker;

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| This directory should contain each of the model factory definitions for
| your application. Factories provide a convenient way to generate new
| model instances for testing / seeding your application's database.
|
*/

$factory->define(App\Model\User::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'email' => $faker->unique()->safeEmail,
        'password' => '$2y$10$z76PZpF4nAVf86t5S53wY.vDuzh6/UanQkgwEPX0Lbqj5jdzdnyqG',
        'remember_token' => \Illuminate\Support\Str::random(10),
    ];
});
