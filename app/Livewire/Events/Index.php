<?php

namespace App\Livewire\Events;

use App\Models\Event;
use Flux\Flux;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Events')]
class Index extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public string $typeFilter = '';

    public function delete(Event $event): void
    {
        $this->authorize('delete', $event);

        $event->delete();

        Flux::toast(variant: 'success', text: 'Event deleted successfully.');
    }

    #[Computed]
    public function events()
    {
        return Event::query()
            ->where('user_id', auth()->id())
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->typeFilter, fn ($q) => $q->where('type', $this->typeFilter))
            ->latest()
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.events.index');
    }
}
