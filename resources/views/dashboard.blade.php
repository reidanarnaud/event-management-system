<x-layouts::app :title="__('Dashboard')">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Dashboard</h1>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Overview of your event management platform</p>
            </div>
            <div class="flex items-center gap-3">
                <flux:button href="{{ route('events.create') }}" wire:navigate icon="plus" variant="primary" class="!bg-gradient-to-r !from-violet-600 !to-indigo-600">
                    New Event
                </flux:button>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="group relative overflow-hidden rounded-2xl border border-violet-200 bg-gradient-to-br from-violet-600 to-indigo-600 p-5 shadow-lg shadow-violet-200 transition-all duration-300 hover:shadow-xl hover:shadow-violet-300 hover:-translate-y-0.5 dark:border-violet-800 dark:shadow-violet-900/30 dark:hover:shadow-violet-800/40">
                <div class="absolute top-3 right-3 opacity-20">
                    <svg class="size-12 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                </div>
                <p class="relative text-sm font-medium text-violet-100">Total Events</p>
                <p class="relative mt-2 text-3xl font-bold text-white">{{ $totalEvents }}</p>
                <a href="{{ route('events.index') }}" wire:navigate class="relative mt-3 inline-flex items-center gap-1 text-xs font-medium text-violet-200 hover:text-white transition-colors">
                    Manage events
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-500 to-teal-600 p-5 shadow-lg shadow-emerald-200 transition-all duration-300 hover:shadow-xl hover:shadow-emerald-300 hover:-translate-y-0.5 dark:border-emerald-800 dark:shadow-emerald-900/30 dark:hover:shadow-emerald-800/40">
                <div class="absolute top-3 right-3 opacity-20">
                    <svg class="size-12 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                </div>
                <p class="relative text-sm font-medium text-emerald-100">Total Clients</p>
                <p class="relative mt-2 text-3xl font-bold text-white">{{ $totalClients }}</p>
                <a href="{{ route('clients.index') }}" wire:navigate class="relative mt-3 inline-flex items-center gap-1 text-xs font-medium text-emerald-200 hover:text-white transition-colors">
                    Manage clients
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-amber-200 bg-gradient-to-br from-amber-500 to-orange-600 p-5 shadow-lg shadow-amber-200 transition-all duration-300 hover:shadow-xl hover:shadow-amber-300 hover:-translate-y-0.5 dark:border-amber-800 dark:shadow-amber-900/30 dark:hover:shadow-amber-800/40">
                <div class="absolute top-3 right-3 opacity-20">
                    <svg class="size-12 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                </div>
                <p class="relative text-sm font-medium text-amber-100">Total Bookings</p>
                <p class="relative mt-2 text-3xl font-bold text-white">{{ $totalBookings }}</p>
                <a href="{{ route('bookings.index') }}" wire:navigate class="relative mt-3 inline-flex items-center gap-1 text-xs font-medium text-amber-200 hover:text-white transition-colors">
                    View bookings
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>

            <div class="group relative overflow-hidden rounded-2xl border border-rose-200 bg-gradient-to-br from-rose-500 to-pink-600 p-5 shadow-lg shadow-rose-200 transition-all duration-300 hover:shadow-xl hover:shadow-rose-300 hover:-translate-y-0.5 dark:border-rose-800 dark:shadow-rose-900/30 dark:hover:shadow-rose-800/40">
                <div class="absolute top-3 right-3 opacity-20">
                    <svg class="size-12 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
                <p class="relative text-sm font-medium text-rose-100">Revenue Collected</p>
                <p class="relative mt-2 text-3xl font-bold text-white">{{ number_format($revenue, 0) }} RWF</p>
                <a href="{{ route('reports.bookings') }}" wire:navigate class="relative mt-3 inline-flex items-center gap-1 text-xs font-medium text-rose-200 hover:text-white transition-colors">
                    View reports
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                <div class="flex items-center justify-between border-b border-zinc-100 px-6 py-4 dark:border-zinc-700">
                    <div class="flex items-center gap-3">
                        <div class="flex size-9 items-center justify-center rounded-lg bg-gradient-to-br from-violet-100 to-indigo-100 dark:from-violet-900/40 dark:to-indigo-900/40">
                            <svg class="size-5 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        </div>
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Upcoming Events</h2>
                    </div>
                    <flux:button size="sm" variant="ghost" href="{{ route('events.index') }}" wire:navigate>
                        View all
                    </flux:button>
                </div>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-700">
                    @forelse ($upcomingEvents as $event)
                        <div class="flex items-center justify-between px-6 py-4 transition-colors hover:bg-zinc-50 dark:hover:bg-zinc-700/50">
                            <div class="flex items-center gap-4">
                                <div class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-zinc-200 bg-zinc-50 text-xs font-bold text-zinc-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                                    {{ $event->date->format('d') }}<br><span class="text-[10px] font-normal">{{ $event->date->format('M') }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-zinc-900 dark:text-white">{{ $event->name }}</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $event->location }}</p>
                                </div>
                            </div>
                            <flux:badge size="sm" variant="{{ $event->type === 'wedding' ? 'pink' : ($event->type === 'conference' ? 'blue' : 'amber') }}">
                                {{ ucfirst($event->type) }}
                            </flux:badge>
                        </div>
                    @empty
                        <div class="flex flex-col items-center py-12 text-zinc-400">
                            <svg class="size-10 mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                            <p class="text-sm">No upcoming events</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                <div class="flex items-center justify-between border-b border-zinc-100 px-6 py-4 dark:border-zinc-700">
                    <div class="flex items-center gap-3">
                        <div class="flex size-9 items-center justify-center rounded-lg bg-gradient-to-br from-amber-100 to-orange-100 dark:from-amber-900/40 dark:to-orange-900/40">
                            <svg class="size-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                        </div>
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Recent Bookings</h2>
                    </div>
                    <flux:button size="sm" variant="ghost" href="{{ route('bookings.index') }}" wire:navigate>
                        View all
                    </flux:button>
                </div>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-700">
                    @forelse ($recentBookings as $booking)
                        <div class="flex items-center justify-between px-6 py-4 transition-colors hover:bg-zinc-50 dark:hover:bg-zinc-700/50">
                            <div class="flex items-center gap-4">
                                <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-zinc-100 text-sm font-semibold text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                                    {{ substr($booking->client->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-medium text-zinc-900 dark:text-white">{{ $booking->client->name }}</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $booking->event->name }}</p>
                                </div>
                            </div>
                            <flux:badge size="sm" variant="{{ $booking->status === 'confirmed' ? 'green' : ($booking->status === 'pending' ? 'amber' : ($booking->status === 'completed' ? 'blue' : 'red')) }}">
                                {{ ucfirst($booking->status) }}
                            </flux:badge>
                        </div>
                    @empty
                        <div class="flex flex-col items-center py-12 text-zinc-400">
                            <svg class="size-10 mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                            <p class="text-sm">No recent bookings</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
