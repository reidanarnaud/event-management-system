<?php

namespace App\Livewire\Bookings;

use App\Models\Booking;
use Flux\Flux;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Bookings')]
class Index extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public function delete(Booking $booking): void
    {
        $this->authorize('delete', $booking);

        $booking->delete();

        Flux::toast(variant: 'success', text: 'Booking deleted successfully.');
    }

    #[Computed]
    public function bookings()
    {
        return Booking::query()
            ->with(['client', 'event'])
            ->where('user_id', auth()->id())
            ->when($this->search, function ($q) {
                $q->whereHas('client', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
                    ->orWhereHas('event', fn ($q) => $q->where('name', 'like', "%{$this->search}%"));
            })
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.bookings.index');
    }
}
