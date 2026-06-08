<?php

namespace App\Livewire\Reports;

use App\Models\Booking;
use App\Models\Event;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Booking Reports')]
class BookingReport extends Component
{
    public string $dateFrom = '';

    public string $dateTo = '';

    public ?int $eventId = null;

    public string $status = '';

    #[Computed]
    public function events()
    {
        return Event::where('user_id', auth()->id())->get();
    }

    #[Computed]
    public function reportData()
    {
        return Booking::query()
            ->with(['client', 'event'])
            ->where('user_id', auth()->id())
            ->when($this->eventId, fn ($q) => $q->where('event_id', $this->eventId))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->dateFrom, fn ($q) => $q->whereHas('event', fn ($q) => $q->whereDate('date', '>=', $this->dateFrom)))
            ->when($this->dateTo, fn ($q) => $q->whereHas('event', fn ($q) => $q->whereDate('date', '<=', $this->dateTo)))
            ->latest()
            ->get();
    }

    #[Computed]
    public function summary()
    {
        $data = $this->reportData;

        return [
            'total_bookings' => $data->count(),
            'total_amount' => $data->sum('amount'),
            'total_paid' => $data->sum('paid_amount'),
            'total_balance' => $data->sum(fn ($b) => $b->balance()),
            'confirmed' => $data->where('status', 'confirmed')->count(),
            'pending' => $data->where('status', 'pending')->count(),
            'completed' => $data->where('status', 'completed')->count(),
            'cancelled' => $data->where('status', 'cancelled')->count(),
        ];
    }

    public function exportPdf()
    {
        $params = http_build_query([
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'event_id' => $this->eventId,
            'status' => $this->status,
        ]);

        $this->redirect(route('reports.bookings.pdf', auth()->user()) . '?' . $params);
    }

    public function render()
    {
        return view('livewire.reports.booking-report');
    }
}
