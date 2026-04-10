<?php

use App\Models\User;
use Database\Seeders\TestUserSeeder;
use Illuminate\Support\Facades\Hash;

test('test user seeder creates a login user', function () {
    $this->seed(TestUserSeeder::class);

    $testUser = User::query()->where('email', 'test@example.com')->first();

    expect($testUser)->not->toBeNull()
        ->and($testUser->name)->toBe('Test User')
        ->and(Hash::check('password', $testUser->password))->toBeTrue();
});
