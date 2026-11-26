<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class RegisteredUserController extends Controller
{
    public function create(): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->with('status', 'Pembuatan akun SIMRS hanya dapat dilakukan oleh administrator.');
    }

    public function store(): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->with('status', 'Pembuatan akun SIMRS hanya dapat dilakukan oleh administrator.');
    }
}
