<div class="space-y-6">
    <div>
        <a href="{{ route('events.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300 mb-4">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
            Back to events
        </a>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Create Event</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Add a new event to the system</p>
    </div>

    <div class="max-w-2xl rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
        <form wire:submit="save" class="space-y-6">
            <flux:input wire:model="name" label="Event Name" placeholder="e.g. Annual Tech Summit" required />

            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="date" label="Event Date" type="date" required />
                <flux:select wire:model="type" label="Event Type" required>
                    <option value="party">Party</option>
                    <option value="wedding">Wedding</option>
                    <option value="conference">Conference</option>
                </flux:select>
            </div>

            <flux:input wire:model="location" label="Location" placeholder="e.g. Kicukiro Conference Hall" required />

            <flux:textarea wire:model="description" label="Description" placeholder="Optional event description" />

            <div class="flex items-center gap-4 border-t border-zinc-100 pt-6 dark:border-zinc-700">
                <flux:button variant="primary" type="submit" class="!bg-gradient-to-r !from-violet-600 !to-indigo-600">
                    <span class="flex items-center gap-2">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                        Create Event
                    </span>
                </flux:button>
                <flux:button variant="ghost" href="{{ route('events.index') }}" wire:navigate>Cancel</flux:button>
            </div>
        </form>
    </div>
</div>
