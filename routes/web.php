<?php

use App\Livewire\Bookings\Create as BookingsCreate;
use App\Livewire\Bookings\Edit as BookingsEdit;
use App\Livewire\Bookings\Index as BookingsIndex;
use App\Livewire\Clients\Create as ClientsCreate;
use App\Livewire\Clients\Edit as ClientsEdit;
use App\Livewire\Clients\Index as ClientsIndex;
use App\Livewire\Events\Create as EventsCreate;
use App\Livewire\Events\Edit as EventsEdit;
use App\Livewire\Events\Index as EventsIndex;
use App\Livewire\Reports\BookingReport;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Event;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return view('dashboard', [
            'totalEvents' => Event::where('user_id', auth()->id())->count(),
            'totalClients' => Client::where('user_id', auth()->id())->count(),
            'totalBookings' => Booking::where('user_id', auth()->id())->count(),
            'upcomingEvents' => Event::where('user_id', auth()->id())
                ->where('date', '>=', now())
                ->orderBy('date')
                ->take(5)
                ->get(),
            'revenue' => Booking::where('user_id', auth()->id())
                ->where('status', '!=', 'cancelled')
                ->sum('paid_amount'),
            'recentBookings' => Booking::with(['client', 'event'])
                ->where('user_id', auth()->id())
                ->latest()
                ->take(5)
                ->get(),
        ]);
    })->name('dashboard');

    Route::livewire('events', EventsIndex::class)->name('events.index');
    Route::livewire('events/create', EventsCreate::class)->name('events.create');
    Route::livewire('events/{event}/edit', EventsEdit::class)->name('events.edit');

    Route::livewire('clients', ClientsIndex::class)->name('clients.index');
    Route::livewire('clients/create', ClientsCreate::class)->name('clients.create');
    Route::livewire('clients/{client}/edit', ClientsEdit::class)->name('clients.edit');

    Route::livewire('bookings', BookingsIndex::class)->name('bookings.index');
    Route::livewire('bookings/create', BookingsCreate::class)->name('bookings.create');
    Route::livewire('bookings/{booking}/edit', BookingsEdit::class)->name('bookings.edit');

    Route::livewire('reports/bookings', BookingReport::class)->name('reports.bookings');

    Route::get('reports/bookings/pdf', function () {
        $query = Booking::with(['client', 'event'])->where('user_id', auth()->id());

        if ($eventId = request('event_id')) {
            $query->where('event_id', $eventId);
        }

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = request('date_from')) {
            $query->whereHas('event', fn ($q) => $q->whereDate('date', '>=', $dateFrom));
        }

        if ($dateTo = request('date_to')) {
            $query->whereHas('event', fn ($q) => $q->whereDate('date', '<=', $dateTo));
        }

        $bookings = $query->latest()->get();

        $summary = [
            'total_bookings' => $bookings->count(),
            'total_amount' => $bookings->sum('amount'),
            'total_paid' => $bookings->sum('paid_amount'),
            'total_balance' => $bookings->sum(fn ($b) => $b->balance()),
            'confirmed' => $bookings->where('status', 'confirmed')->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
        ];

        $pdf = Pdf::loadView('livewire.reports.booking-pdf', [
            'bookings' => $bookings,
            'summary' => $summary,
            'generatedAt' => now()->format('Y-m-d H:i:s'),
        ]);

        return $pdf->download('booking-report-' . now()->format('Y-m-d') . '.pdf');
    })->name('reports.bookings.pdf')->middleware(['auth', 'verified']);
});

require __DIR__.'/settings.php';
