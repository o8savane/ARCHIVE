<?php

use App\Http\Controllers\DashboardConttoler;
use App\Livewire\AdminBoites;
use App\Livewire\AdminDocuments;
use App\Livewire\AdminSorties;
use App\Livewire\AdminTickets;
use App\Livewire\AdminUsers;
use App\Livewire\Users;
use App\Livewire\Agences;
use App\Livewire\Boites;
use App\Livewire\Clients;
use App\Livewire\Documents;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Appearance;
use App\Livewire\Tickets;
use Illuminate\Support\Facades\Route;


Route::get('/',[DashboardConttoler::class,'index'])
->middleware(['auth', 'verified','expire'])
->name('home');

Route::get('dashboard', [DashboardConttoler::class,'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';


/*
   ESPACE ADMIN ROUTES
*/

//users
Route::get('admin/users', AdminUsers::class)->middleware(['auth', 'verified','admin'])->name('admin.users.index');

//client
Route::get('admin/clients', Clients::class)->middleware(['auth', 'verified','admin'])->name('admin.clients.index');

//admin-boite
Route::get('admin/boites', AdminBoites::class)->middleware(['auth', 'verified','operateur'])->name('admin.boites.index');

//admin-document
Route::get('admin/documents', AdminDocuments::class)->middleware(['auth', 'verified','operateur'])->name('admin.documents.index');

//admin-document
Route::get('admin/sorties', AdminSorties::class)->middleware(['auth', 'verified','operateur'])->name('admin.sorties.index');

//admin-ticket
Route::get('admin/tickets', AdminTickets::class)->middleware(['auth', 'verified','operateur'])->name('admin.tickets.index');

/*
   ESPACE CLIENT ROUTES
*/

//agence
Route::get('client/agences', Agences::class)->middleware(['auth', 'verified','client'])->name('agence.index');

//boites
Route::get('client/boites', Boites::class)->middleware(['auth', 'verified','user'])->name('boite.index');

//document
Route::get('client/documents', Documents::class)->middleware(['auth', 'verified','user'])->name('document.index');

//users
Route::get('client/users', Users::class)->middleware(['auth', 'verified','client'])->name('users.index');


//demande
Route::get('client/tickets', Tickets::class)->middleware(['auth', 'verified','user'])->name('tickets.index');