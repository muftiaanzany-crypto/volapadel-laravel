<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected function currentUser(Request $request): ?User
    {
        return Auth::user();
    }

    protected function redirectIfGuest(Request $request): ?RedirectResponse
    {
        if (Auth::check()) {
            return null;
        }

        return redirect()
            ->route('login')
            ->withErrors(['login' => 'Silakan masuk terlebih dahulu untuk mengelola event dan peserta seminar.']);
    }
}
