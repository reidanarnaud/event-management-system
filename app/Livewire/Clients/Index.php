<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Flux\Flux;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Clients')]
class Index extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public function delete(Client $client): void
    {
        $this->authorize('delete', $client);

        $client->delete();

        Flux::toast(variant: 'success', text: 'Client deleted successfully.');
    }

    #[Computed]
    public function clients()
    {
        return Client::query()
            ->where('user_id', auth()->id())
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.clients.index');
    }
}
