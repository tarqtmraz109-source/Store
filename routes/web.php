<?php

use App\Http\Controllers\HomeController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/logout', function (Request $request): RedirectResponse {
    $guard = Auth::guard();

    if ($guard->check()) {
        $guard->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return redirect()->route('admin.dashboard');
})->name('logout');
