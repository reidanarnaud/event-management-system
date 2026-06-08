<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">
        <div class="text-center">
            <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 to-indigo-600 shadow-lg shadow-violet-200 dark:shadow-violet-900/30">
                <svg class="size-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </div>
            <x-auth-header :title="__('Create your account')" :description="__('Fill in the details below to get started')" />
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <flux:input
                    name="name"
                    :label="__('Full name')"
                    :value="old('name')"
                    type="text"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="John Doe"
                />
                <flux:input
                    name="username"
                    :label="__('Username')"
                    :value="old('username')"
                    type="text"
                    required
                    autocomplete="username"
                    placeholder="johndoe"
                />
            </div>

            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <div class="grid grid-cols-2 gap-4">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Password')"
                    viewable
                />
                <flux:input
                    name="password_confirmation"
                    :label="__('Confirm password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Confirm password')"
                    viewable
                />
            </div>

            <flux:button variant="primary" type="submit" class="w-full !bg-gradient-to-r !from-violet-600 !to-indigo-600 !shadow-lg !shadow-violet-200 hover:!shadow-xl hover:!shadow-violet-300 dark:!shadow-violet-900/30">
                <span class="flex items-center gap-2">
                    {{ __('Create account') }}
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </span>
            </flux:button>
        </form>

        <div class="text-center">
            <flux:text class="text-sm text-zinc-500">
                {{ __('Already have an account?') }}
                <flux:link :href="route('login')" wire:navigate class="font-semibold !text-violet-600 hover:!text-violet-700 dark:!text-violet-400">{{ __('Log in') }}</flux:link>
            </flux:text>
        </div>
    </div>
</x-layouts::auth>
