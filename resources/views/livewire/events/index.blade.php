<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Events</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Manage all your events</p>
        </div>
        <flux:button href="{{ route('events.create') }}" wire:navigate variant="primary" class="!bg-gradient-to-r !from-violet-600 !to-indigo-600">
            <span class="flex items-center gap-2">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Create Event
            </span>
        </flux:button>
    </div>

    <div class="flex flex-wrap items-end gap-3 rounded-2xl border border-zinc-200 bg-zinc-50/50 p-4 dark:border-zinc-700 dark:bg-zinc-800/50">
        <div class="flex-1 min-w-60">
            <flux:input wire:model.live="search" placeholder="Search events..." />
        </div>
        <div class="w-40">
            <flux:select wire:model.live="typeFilter">
                <option value="">All Types</option>
                <option value="wedding">Weddings</option>
                <option value="conference">Conferences</option>
                <option value="party">Parties</option>
            </flux:select>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Type</flux:table.column>
                <flux:table.column>Date</flux:table.column>
                <flux:table.column>Location</flux:table.column>
                <flux:table.column>Bookings</flux:table.column>
                <flux:table.column>Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($this->events as $event)
                    <flux:table.row>
                        <flux:table.cell>
                            <div class="flex items-center gap-3">
                                <div class="flex size-9 items-center justify-center rounded-lg bg-gradient-to-br from-violet-100 to-indigo-100 text-xs font-bold text-violet-600 dark:from-violet-900/40 dark:to-indigo-900/40 dark:text-violet-400">
                                    {{ substr($event->name, 0, 2) }}
                                </div>
                                <span class="font-medium text-zinc-900 dark:text-white">{{ $event->name }}</span>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge variant="{{ $event->type === 'wedding' ? 'pink' : ($event->type === 'conference' ? 'blue' : 'amber') }}" size="sm">
                                {{ ucfirst($event->type) }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="text-zinc-600 dark:text-zinc-400">{{ $event->date->format('M d, Y') }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-600 dark:text-zinc-400">{{ $event->location }}</flux:table.cell>
                        <flux:table.cell>
                            <span class="inline-flex items-center justify-center rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300">{{ $event->bookings->count() }}</span>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center gap-1">
                                <flux:button size="sm" variant="ghost" href="{{ route('events.edit', $event) }}" wire:navigate>
                                    Edit
                                </flux:button>
                                <flux:button size="sm" variant="danger" wire:confirm="Are you sure you want to delete this event?" wire:click="delete({{ $event->event_id }})">
                                    Delete
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6">
                            <div class="flex flex-col items-center py-16 text-zinc-400">
                                <svg class="size-12 mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                <p class="text-sm font-medium">No events found</p>
                                <p class="text-xs mt-1">Create your first event to get started.</p>
                                <flux:button href="{{ route('events.create') }}" wire:navigate size="sm" variant="primary" class="mt-4">
                                    Create Event
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>

    <div>
        {{ $this->events->links() }}
    </div>
</div>
