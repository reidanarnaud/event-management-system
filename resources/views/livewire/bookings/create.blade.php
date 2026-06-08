<div class="space-y-6">
    <div>
        <a href="{{ route('bookings.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300 mb-4">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
            Back to bookings
        </a>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Create Booking</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Book a client for an event</p>
    </div>

    <div class="max-w-2xl rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
        <form wire:submit="save" class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <flux:select wire:model="client_id" label="Client" placeholder="Select a client..." required>
                    @foreach ($this->clients as $client)
                        <option value="{{ $client->client_id }}">{{ $client->name }} — {{ $client->phone }}</option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="event_id" label="Event" placeholder="Select an event..." required>
                    @foreach ($this->events as $event)
                        <option value="{{ $event->event_id }}">{{ $event->name }} — {{ $event->date->format('M d, Y') }}</option>
                    @endforeach
                </flux:select>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <flux:select wire:model="status" label="Status" required>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </flux:select>

                <flux:input wire:model="guest_count" label="Guest Count" type="number" min="1" required />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="amount" label="Total Amount (RWF)" type="number" step="0.01" min="0" required />
                <flux:input wire:model="paid_amount" label="Paid Amount (RWF)" type="number" step="0.01" min="0" required />
            </div>

            <flux:textarea wire:model="notes" label="Notes" placeholder="Optional booking notes" />

            <div class="flex items-center gap-4 border-t border-zinc-100 pt-6 dark:border-zinc-700">
                <flux:button variant="primary" type="submit" class="!bg-gradient-to-r !from-violet-600 !to-indigo-600">
                    <span class="flex items-center gap-2">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                        Create Booking
                    </span>
                </flux:button>
                <flux:button variant="ghost" href="{{ route('bookings.index') }}" wire:navigate>Cancel</flux:button>
            </div>
        </form>
    </div>
</div>
