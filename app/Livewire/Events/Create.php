<?php

namespace App\Livewire\Events;

use App\Models\Event;
use Flux\Flux;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Create Event')]
class Create extends Component
{
    use AuthorizesRequests;

    public string $name = '';

    public string $date = '';

    public string $location = '';

    public string $description = '';

    public string $type = 'party';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:wedding,conference,party'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        Event::create([
            'name' => $this->name,
            'date' => $this->date,
            'location' => $this->location,
            'description' => $this->description,
            'type' => $this->type,
            'user_id' => auth()->id(),
        ]);

        Flux::toast(variant: 'success', text: 'Event created successfully.');

        $this->redirect(route('events.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.events.create');
    }
}
