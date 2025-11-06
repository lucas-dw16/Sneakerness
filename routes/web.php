<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VerkoperController;
use App\Http\Controllers\StandController;
use App\Http\Controllers\ContactpersoonController;
use App\Http\Controllers\ContactPerVerkoperController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/**
 * Web Routes
 * 
 * Definieert alle routes voor de Sneakerness applicatie.
 * Routes zijn beschermd met auth middleware en role-based middleware.
 * 
 * Rollen:
 * - organisator: Volledige toegang tot alle routes (admin)
 * - verkoper: Toegang tot eigen stands, tickets en contactpersonen
 * - bezoeker: Toegang tot tickets bekijken/kopen en evenementen browse
 */

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes worden afgehandeld door Laravel Fortify

// Logout fallback voor GET requests (redirect naar dashboard met melding)
Route::get('/logout', function () {
    return redirect()->route('dashboard')->with('info', 'Gebruik de uitlog knop in de sidebar om uit te loggen.');
})->name('logout.fallback');

// Protected routes - alleen voor ingelogde gebruikers
Route::middleware(['auth'])->group(function () {
    // Dashboard - toegankelijk voor alle rollen
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Events - public facing voor bezoekers (EventController)
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{evenement}', [EventController::class, 'show'])->name('events.show');
    
    // Payment routes - betaal simulatie
    Route::get('/payment/{evenement}/checkout', [PaymentController::class, 'showPaymentPage'])->name('payment.checkout');
    Route::post('/payment/{evenement}/process', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/success/{ticket}', [PaymentController::class, 'success'])->name('payment.success');
    
    // Stand payment routes (voor verkopers)
    Route::get('/payment/stand/{stand}', [PaymentController::class, 'createStandPayment'])->name('payment.stand.create');
    Route::post('/payment/stand/{stand}/process', [PaymentController::class, 'processStandPayment'])->name('payment.stand.process');
    Route::get('/payment/stand/{stand}/success', [PaymentController::class, 'standPaymentSuccess'])->name('payment.stand.success');
    
    // Ticket purchase route (voor bezoekers) - DEPRECATED, gebruik payment flow
    Route::post('/events/{evenement}/purchase', [TicketController::class, 'purchase'])->name('tickets.purchase');
    
    // Mijn Tickets - voor bezoekers
    Route::get('/my-tickets', [TicketController::class, 'myTickets'])->name('tickets.my-tickets');
    
    // Ticket management voor bezoekers (annuleren, wijzigen)
    Route::get('/tickets/{ticket}/edit-own', [TicketController::class, 'editOwn'])->name('tickets.edit-own');
    Route::put('/tickets/{ticket}/update-own', [TicketController::class, 'updateOwn'])->name('tickets.update-own');
    Route::delete('/tickets/{ticket}/cancel-own', [TicketController::class, 'cancelOwn'])->name('tickets.cancel-own');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');

    // Tickets - toegankelijk voor alle ingelogde gebruikers
    // Organisator ziet alles, verkoper/bezoeker ziet alleen eigen tickets
    Route::resource('tickets', TicketController::class);
    
    // Ticket cancel route (alleen organisator)
    Route::post('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');

    // Evenementen - toegankelijk voor alle rollen (read-only voor niet-admins)
    Route::get('/evenementen', [EvenementController::class, 'index'])->name('evenementen.index');
    Route::get('/evenementen/{evenement}', [EvenementController::class, 'show'])->name('evenementen.show');

    // Stands - toegankelijk voor verkopers en organisators
    // Verkopers zien alleen eigen stands, organisator ziet alles
    Route::resource('stands', StandController::class);
    
    // Beschikbare stands - verkopers kunnen hier stands reserveren
    Route::get('/beschikbare-stands', [StandController::class, 'beschikbaar'])->name('stands.beschikbaar');
    Route::post('/stands/{stand}/reserveer', [StandController::class, 'reserveer'])->name('stands.reserveer');
    
    // Contactpersonen - toegankelijk voor verkopers en organisators
    // Verkopers zien alleen eigen contactpersonen, organisator ziet alles
    Route::resource('contactpersonen', ContactpersoonController::class)->parameters([
        'contactpersonen' => 'contactpersoon'
    ]);
    
    // Contactpersoon koppelen/ontkoppelen (alleen organisator)
    Route::post('/contactpersonen/{contactpersoon}/koppel-verkoper', [ContactpersoonController::class, 'koppelVerkoper'])
        ->name('contactpersonen.koppel-verkoper');
    Route::delete('/contactpersonen/{contactpersoon}/ontkoppel-verkoper/{verkoper}', [ContactpersoonController::class, 'ontkoppelVerkoper'])
        ->name('contactpersonen.ontkoppel-verkoper');
    Route::delete('/contactpersonen/{contactpersoon}/ontkoppel-alle-verkopers', [ContactpersoonController::class, 'ontkoppelAlleVerkopers'])
        ->name('contactpersonen.ontkoppel-alle-verkopers');

    // Routes only for Organisator role (Admin)
    Route::middleware(['App\Http\Middleware\EnsureUserHasRole:organisator'])->group(function () {
        // Instellingen - Gebruikersbeheer
        Route::resource('users', UserController::class)->except(['show']);
        
        // Evenementen management (create, edit, delete)
        Route::get('/evenementen/create', [EvenementController::class, 'create'])->name('evenementen.create');
        Route::post('/evenementen', [EvenementController::class, 'store'])->name('evenementen.store');
        Route::get('/evenementen/{evenement}/edit', [EvenementController::class, 'edit'])->name('evenementen.edit');
        Route::put('/evenementen/{evenement}', [EvenementController::class, 'update'])->name('evenementen.update');
        Route::delete('/evenementen/{evenement}', [EvenementController::class, 'destroy'])->name('evenementen.destroy');
        
        // Verkoper management (alleen voor admins)
        Route::resource('verkopers', VerkoperController::class);
        
        // Contact-verkoper koppeling
        Route::resource('contact-per-verkopers', ContactPerVerkoperController::class);
        
        // Toast Demo (only for development/testing)
        Route::get('/demo/toast', function () {
            return view('demo-toast');
        })->name('demo.toast.show');
        
        Route::post('/demo/toast', function () {
            $type = request('type', 'info');
            $message = request('message', 'Test melding');
            
            return redirect()->route('demo.toast.show')->with($type, $message);
        })->name('demo.toast');
    });
});

