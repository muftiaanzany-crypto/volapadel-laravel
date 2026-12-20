<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;

/**
 * Base TestCase
 * -----------------------------------------------------------------------------
 * Kelas dasar untuk pengujian fitur menggunakan database test (SQLite in-memory
 * atau database MySQL testing).
 */
abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    /**
     * Helper untuk membuat user uji coba di database.
     */
    protected function createUser(
        string $username = 'admin',
        string $password = 'admin123',
        string $name = 'Administrator'
    ): User {
        return User::create([
            'name' => $name,
            'username' => strtolower($username),
            'password' => Hash::make($password),
        ]);
    }
}
