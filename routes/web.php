<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\BarberSchedule;
use App\Http\Controllers\WebhookController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/webhook/midtrans', [WebhookController::class, 'handleMidtrans']);

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'owner') {
            return view('owner.dashboard');
        } elseif (auth()->user()->role === 'barber') {
            return view('barber.dashboard');
        }
        return redirect()->route('book');
    })->name('dashboard');

    Route::prefix('owner')->group(function () {
        Route::get('/barbers', function () {
            if (auth()->user()->role !== 'owner') abort(403);
            return view('owner.barbers');
        })->name('owner.barbers');

        Route::get('/barbers/{user}', function (\App\Models\User $user) {
            if (auth()->user()->role !== 'owner' || $user->role !== 'barber') abort(403);
            return view('owner.barber-analysis', ['barber' => $user]);
        })->name('owner.barber-analysis')->withTrashed();

        Route::get('/barbers/edit/{user}', function (\App\Models\User $user) {
            if (auth()->user()->role !== 'owner' || $user->role !== 'barber') abort(403);
            return view('owner.barbers', ['edit_id' => $user->id]);
        })->name('owner.barbers.edit')->withTrashed();

        Route::get('/customers', function () {
            if (auth()->user()->role !== 'owner') abort(403);
            return view('owner.customers');
        })->name('owner.customers');

        Route::get('/customers/{user}', function (\App\Models\User $user) {
            if (auth()->user()->role !== 'owner' || $user->role !== 'customer') abort(403);
            return view('owner.customer-chronicle', ['customer' => $user]);
        })->name('owner.customer-chronicle');
        Route::get('/services', function () {
            if (auth()->user()->role !== 'owner') abort(403);
            return view('owner.services');
        })->name('owner.services');
    });

    Route::get('/book', function () {
        if (auth()->user()->role !== 'customer') return redirect()->route('dashboard');
        return view('book');
    })->name('book');

    Route::get('/book/history', function () {
        if (auth()->user()->role !== 'customer') return redirect()->route('dashboard');
        return view('history');
    })->name('history');

    Route::get('/schedule', function () {
        if (auth()->user()->role !== 'barber' && auth()->user()->role !== 'owner') abort(403);
        return view('barber.schedule-page');
    })->name('schedule');

    Route::view('profile', 'profile')
        ->name('profile');
});

require __DIR__.'/auth.php';
