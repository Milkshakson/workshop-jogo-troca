<?php

use App\Livewire\Pages\Arena\Index as ArenaIndex;
use App\Livewire\Pages\Arena\MatchSetup;
use App\Livewire\Pages\Auth\ForgotPassword;
use App\Livewire\Pages\Auth\Login;
use App\Livewire\Pages\Auth\Register;
use App\Livewire\Pages\Auth\ResetPassword;
use App\Livewire\Pages\Auth\VerifyEmailNotice;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::livewire('/register', Register::class)->name('register');
    Route::livewire('/login', Login::class)->name('login');
    Route::livewire('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::livewire('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::middleware('auth')->group(function (): void {
    Route::livewire('/email/verify', VerifyEmailNotice::class)->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('arena');
        }

        $request->fulfill();

        return redirect()->route('arena')->with('success', 'E-mail verificado com sucesso.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('arena');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Enviamos um novo link de verificação para o seu e-mail.');
    })->middleware('throttle:6,1')->name('verification.send');

    Route::post('/logout', function (Request $request) {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    Route::livewire('/settings', 'pages::settings.index')->name('settings');
});

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::livewire('/arena', ArenaIndex::class)->name('arena');
    Route::livewire('/arena/new-match', MatchSetup::class)->name('arena.match-setup');
    Route::livewire('/arena/match/{match}', 'pages::arena.match-board')->name('arena.match.show');
    Route::livewire('/arena/match/{match}/results', 'pages::arena.match-results')->name('arena.match.results');
    Route::livewire('/leaderboard', 'pages::leaderboard.index')->name('leaderboard');
});
