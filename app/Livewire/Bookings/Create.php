<?php

namespace App\Livewire\Bookings;

use App\Models\Booking;
use App\Models\Client;
use App\Models\Event;
use Flux\Flux;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Create Booking')]
class Create extends Component
{
    use AuthorizesRequests;

    public int $client_id = 0;

    public int $event_id = 0;

    public string $status = 'pending';

    public int $guest_count = 1;

    public string $notes = '';

    public float $amount = 0;

    public float $paid_amount = 0;

    protected function rules(): array
    {
        return [
            'client_id' => ['required', 'exists:clients,client_id'],
            'event_id' => ['required', 'exists:events,event_id'],
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'amount' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0', 'lte:amount'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        Booking::create([
            'client_id' => $this->client_id,
            'event_id' => $this->event_id,
            'status' => $this->status,
            'guest_count' => $this->guest_count,
            'notes' => $this->notes,
            'amount' => $this->amount,
            'paid_amount' => $this->paid_amount,
            'user_id' => auth()->id(),
        ]);

        Flux::toast(variant: 'success', text: 'Booking created successfully.');

        $this->redirect(route('bookings.index'), navigate: true);
    }

    #[Computed]
    public function clients()
    {
        return Client::where('user_id', auth()->id())->get();
    }

    #[Computed]
    public function events()
    {
        return Event::where('user_id', auth()->id())->get();
    }

    public function render()
    {
        return view('livewire.bookings.create');
    }
}
