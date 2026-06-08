<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Flux\Flux;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Edit Client')]
class Edit extends Component
{
    use AuthorizesRequests;

    public Client $client;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $address = '';

    public function mount(Client $client): void
    {
        $this->authorize('update', $client);

        $this->client = $client;
        $this->name = $client->name;
        $this->phone = $client->phone;
        $this->email = $client->email ?? '';
        $this->address = $client->address ?? '';
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        $this->client->update([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email ?: null,
            'address' => $this->address ?: null,
        ]);

        Flux::toast(variant: 'success', text: 'Client updated successfully.');

        $this->redirect(route('clients.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.clients.edit');
    }
}
