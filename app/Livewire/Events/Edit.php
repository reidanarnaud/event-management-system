<?php

namespace App\Livewire\Events;

use App\Models\Event;
use Flux\Flux;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit Event')]
class Edit extends Component
{
    use AuthorizesRequests;

    public Event $event;

    public string $name = '';

    public string $date = '';

    public string $location = '';

    public string $description = '';

    public string $type = '';

    public function mount(Event $event): void
    {
        $this->authorize('update', $event);

        $this->event = $event;
        $this->name = $event->name;
        $this->date = $event->date->format('Y-m-d');
        $this->location = $event->location;
        $this->description = $event->description ?? '';
        $this->type = $event->type;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:wedding,conference,party'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        $this->event->update([
            'name' => $this->name,
            'date' => $this->date,
            'location' => $this->location,
            'description' => $this->description,
            'type' => $this->type,
        ]);

        Flux::toast(variant: 'success', text: 'Event updated successfully.');

        $this->redirect(route('events.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.events.edit');
    }
}
