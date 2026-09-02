<nav x-data="{ open: false }" class="temple-nav">
    <div class="max-w-[100rem] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 shrink-0">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/15 ring-2 ring-amber-300/40 overflow-hidden">
                        <x-application-logo class="!max-w-10 !max-h-10 h-10 w-10 rounded-full object-cover" />
                    </div>
                    <div class="hidden sm:block">
                        <span class="block text-sm font-bold text-white leading-tight">{{ config('app.name') }}</span>
                        <span class="block text-xs text-orange-200/90">Donation & Expense Manager</span>
                    </div>
                </a>

                <div class="hidden sm:flex items-center gap-1">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('donations.index')" :active="request()->routeIs('donations.*')">
                        {{ __('Donations') }}
                    </x-nav-link>
                    <x-nav-link :href="route('expenses.index')" :active="request()->routeIs('expenses.*')">
                        {{ __('Expenses') }}
                    </x-nav-link>
                    <x-nav-link :href="route('deposits.index')" :active="request()->routeIs('deposits.*')">
                        {{ __('Cash Deposits') }}
                    </x-nav-link>
                    <x-nav-link :href="route('festivals.index')" :active="request()->routeIs('festivals.*')">
                        {{ __('Events') }}
                    </x-nav-link>
                    <x-nav-link :href="route('expense-categories.index')" :active="request()->routeIs('expense-categories.*')">
                        {{ __('Categories') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-orange-100 bg-white/10 hover:bg-white/15 border border-white/10 transition">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-400/20 text-amber-100 text-xs font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden md:block">{{ Auth::user()->name }}</span>
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-orange-100 hover:bg-white/10 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/10 bg-red-950/50">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('donations.index')" :active="request()->routeIs('donations.*')">
                {{ __('Donations') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('expenses.index')" :active="request()->routeIs('expenses.*')">
                {{ __('Expenses') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('deposits.index')" :active="request()->routeIs('deposits.*')">
                {{ __('Cash Deposits') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('festivals.index')" :active="request()->routeIs('festivals.*')">
                {{ __('Events') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('expense-categories.index')" :active="request()->routeIs('expense-categories.*')">
                {{ __('Categories') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-4 border-t border-white/10 px-4">
            <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
            <div class="font-medium text-sm text-orange-200/80">{{ Auth::user()->email }}</div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
