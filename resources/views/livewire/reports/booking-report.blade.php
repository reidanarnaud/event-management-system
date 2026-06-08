<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Booking Reports</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Generate and view booking reports</p>
    </div>

    <div class="flex flex-wrap items-end gap-3 rounded-2xl border border-zinc-200 bg-zinc-50/50 p-4 dark:border-zinc-700 dark:bg-zinc-800/50">
        <flux:input wire:model.live="dateFrom" label="Date From" type="date" />
        <flux:input wire:model.live="dateTo" label="Date To" type="date" />
        <flux:select wire:model.live="eventId" label="Event" class="min-w-44">
            <option value="">All Events</option>
            @foreach ($this->events as $event)
                <option value="{{ $event->event_id }}">{{ $event->name }}</option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="status" label="Status" class="min-w-36">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </flux:select>
        <flux:button wire:click="exportPdf" variant="primary" class="!bg-gradient-to-r !from-violet-600 !to-indigo-600">
            <span class="flex items-center gap-2">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Export PDF
            </span>
        </flux:button>
    </div>

    @if ($this->reportData->isNotEmpty())
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-violet-200 bg-gradient-to-br from-violet-50 to-white p-5 dark:border-violet-800 dark:from-violet-900/20 dark:to-zinc-800">
                <p class="text-sm font-medium text-violet-600 dark:text-violet-400">Total Bookings</p>
                <p class="mt-2 text-3xl font-bold text-violet-700 dark:text-violet-300">{{ $this->summary['total_bookings'] }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-white p-5 dark:border-emerald-800 dark:from-emerald-900/20 dark:to-zinc-800">
                <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">Total Amount</p>
                <p class="mt-2 text-3xl font-bold text-emerald-700 dark:text-emerald-300">{{ number_format($this->summary['total_amount'], 0) }} RWF</p>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-gradient-to-br from-amber-50 to-white p-5 dark:border-amber-800 dark:from-amber-900/20 dark:to-zinc-800">
                <p class="text-sm font-medium text-amber-600 dark:text-amber-400">Total Paid</p>
                <p class="mt-2 text-3xl font-bold text-amber-700 dark:text-amber-300">{{ number_format($this->summary['total_paid'], 0) }} RWF</p>
            </div>
            <div class="rounded-2xl border border-rose-200 bg-gradient-to-br from-rose-50 to-white p-5 dark:border-rose-800 dark:from-rose-900/20 dark:to-zinc-800">
                <p class="text-sm font-medium text-rose-600 dark:text-rose-400">Outstanding Balance</p>
                <p class="mt-2 text-3xl font-bold text-rose-700 dark:text-rose-300">{{ number_format($this->summary['total_balance'], 0) }} RWF</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Client</flux:table.column>
                    <flux:table.column>Event</flux:table.column>
                    <flux:table.column>Date</flux:table.column>
                    <flux:table.column>Status</flux:table.column>
                    <flux:table.column class="text-right">Guests</flux:table.column>
                    <flux:table.column class="text-right">Amount</flux:table.column>
                    <flux:table.column class="text-right">Paid</flux:table.column>
                    <flux:table.column class="text-right">Balance</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($this->reportData as $booking)
                        <flux:table.row>
                            <flux:table.cell class="font-medium text-zinc-900 dark:text-white">{{ $booking->client->name }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-600 dark:text-zinc-400">{{ $booking->event->name }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-600 dark:text-zinc-400">{{ $booking->event->date->format('M d, Y') }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" variant="{{ $booking->status === 'confirmed' ? 'green' : ($booking->status === 'pending' ? 'amber' : ($booking->status === 'completed' ? 'blue' : 'red')) }}">
                                    {{ ucfirst($booking->status) }}
                                </flux:badge>
                            </flux:table.cell>
                            <flux:table.cell class="text-right">{{ $booking->guest_count }}</flux:table.cell>
                            <flux:table.cell class="text-right font-medium">{{ number_format($booking->amount, 0) }} RWF</flux:table.cell>
                            <flux:table.cell class="text-right">{{ number_format($booking->paid_amount, 0) }} RWF</flux:table.cell>
                            <flux:table.cell class="text-right font-medium {{ $booking->balance() > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                                {{ number_format($booking->balance(), 0) }} RWF
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </div>
    @else
        <div class="flex flex-col items-center justify-center py-24 text-zinc-400">
            <svg class="size-16 mb-4 opacity-30" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
            <p class="text-sm font-medium">No data matches your filters</p>
            <p class="text-xs mt-1">Adjust your filter criteria or create some bookings first.</p>
        </div>
    @endif
</div>
