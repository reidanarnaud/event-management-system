<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Bookings</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Track all event bookings</p>
        </div>
        <flux:button href="{{ route('bookings.create') }}" wire:navigate variant="primary" class="!bg-gradient-to-r !from-violet-600 !to-indigo-600">
            <span class="flex items-center gap-2">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Create Booking
            </span>
        </flux:button>
    </div>

    <div class="flex flex-wrap items-end gap-3 rounded-2xl border border-zinc-200 bg-zinc-50/50 p-4 dark:border-zinc-700 dark:bg-zinc-800/50">
        <div class="flex-1 min-w-60">
            <flux:input wire:model.live="search" placeholder="Search by client or event..." />
        </div>
        <div class="w-40">
            <flux:select wire:model.live="statusFilter">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </flux:select>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Client</flux:table.column>
                <flux:table.column>Event</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Guests</flux:table.column>
                <flux:table.column class="text-right">Amount</flux:table.column>
                <flux:table.column class="text-right">Paid</flux:table.column>
                <flux:table.column class="text-right">Balance</flux:table.column>
                <flux:table.column>Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($this->bookings as $booking)
                    <flux:table.row>
                        <flux:table.cell>
                            <div class="flex items-center gap-3">
                                <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-amber-100 to-orange-100 text-xs font-bold text-amber-600 dark:from-amber-900/40 dark:to-orange-900/40 dark:text-amber-400">
                                    {{ substr($booking->client->name, 0, 2) }}
                                </div>
                                <span class="font-medium text-zinc-900 dark:text-white">{{ $booking->client->name }}</span>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-600 dark:text-zinc-400">{{ $booking->event->name }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge variant="{{ $booking->status === 'confirmed' ? 'green' : ($booking->status === 'pending' ? 'amber' : ($booking->status === 'completed' ? 'blue' : 'red')) }}" size="sm">
                                {{ ucfirst($booking->status) }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <span class="inline-flex items-center justify-center rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300">{{ $booking->guest_count }}</span>
                        </flux:table.cell>
                        <flux:table.cell class="text-right font-medium text-zinc-900 dark:text-white">{{ number_format($booking->amount, 0) }} RWF</flux:table.cell>
                        <flux:table.cell class="text-right text-zinc-600 dark:text-zinc-400">{{ number_format($booking->paid_amount, 0) }} RWF</flux:table.cell>
                        <flux:table.cell class="text-right font-medium {{ $booking->balance() > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                            {{ number_format($booking->balance(), 0) }} RWF
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center gap-1">
                                <flux:button size="sm" variant="ghost" href="{{ route('bookings.edit', $booking) }}" wire:navigate>
                                    Edit
                                </flux:button>
                                <flux:button size="sm" variant="danger" wire:confirm="Are you sure you want to delete this booking?" wire:click="delete({{ $booking->booking_id }})">
                                    Delete
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="8">
                            <div class="flex flex-col items-center py-16 text-zinc-400">
                                <svg class="size-12 mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                                <p class="text-sm font-medium">No bookings found</p>
                                <p class="text-xs mt-1">Create your first booking to get started.</p>
                                <flux:button href="{{ route('bookings.create') }}" wire:navigate size="sm" variant="primary" class="mt-4">
                                    Create Booking
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>

    <div>
        {{ $this->bookings->links() }}
    </div>
</div>
