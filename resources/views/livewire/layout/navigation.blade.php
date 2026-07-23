<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div x-data="{ open: false }" class="fixed inset-x-0 top-0 z-50 px-4 pt-4 sm:px-6">
    <!-- Floating Navbar -->
    <nav class="mx-auto max-w-7xl rounded-3xl border border-white/40 bg-white/70 shadow-xl shadow-slate-900/10 backdrop-blur-xl ring-1 ring-black/5">
        <div class="px-4 sm:px-6">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-8">
                    <!-- Logo -->
                    <div class="flex shrink-0 items-center">
                        <a href="{{ route('dashboard') }}" wire:navigate class="group flex items-center gap-2">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-teal-600 text-white shadow-lg shadow-teal-600/30 transition-transform duration-200 group-hover:scale-105">
                                <i class="fa-solid fa-paw text-lg"></i>
                            </span>
                            <x-application-logo class="hidden h-9 w-auto fill-current text-teal-700 sm:block" />
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden items-center gap-1 sm:flex">
                        <a href="{{ route('dashboard') }}" wire:navigate
                            @class([
                                'inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-all duration-200',
                                'bg-teal-600 text-white shadow-md shadow-teal-600/25' => request()->routeIs('dashboard'),
                                'text-slate-600 hover:bg-teal-50 hover:text-teal-700' => ! request()->routeIs('dashboard'),
                            ])>
                            <i class="fa-solid fa-map-location-dot text-base"></i>
                            {{ __('Mapa de Pets') }}
                        </a>

                        <a href="{{ route('pets.index') }}"
                            @class([
                                'inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-all duration-200',
                                'bg-teal-600 text-white shadow-md shadow-teal-600/25' => request()->routeIs('pets.index'),
                                'text-slate-600 hover:bg-teal-50 hover:text-teal-700' => ! request()->routeIs('pets.index'),
                            ])>
                            <i class="fa-solid fa-paw text-base"></i>
                            {{ __('Pets Perdidos') }}
                        </a>

                        @auth
                            <a href="{{ route('minhas.publicacoes') }}"
                                @class([
                                    'inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-all duration-200',
                                    'bg-teal-600 text-white shadow-md shadow-teal-600/25' => request()->routeIs('minhas.publicacoes'),
                                    'text-slate-600 hover:bg-teal-50 hover:text-teal-700' => ! request()->routeIs('minhas.publicacoes'),
                                ])>
                                <i class="fa-solid fa-list-ul text-base"></i>
                                {{ __('Minhas Publicações') }}
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Settings / Login -->
                <div class="hidden items-center gap-3 sm:flex">
                    @auth
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center gap-2 rounded-full border border-white/60 bg-white/60 py-1.5 pl-1.5 pr-3 text-sm font-medium text-slate-700 shadow-sm backdrop-blur transition duration-150 ease-in-out hover:border-teal-200 hover:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/30">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-teal-500 to-teal-600 text-sm font-semibold text-white shadow-sm">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                    <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                                    <div>
                                        <svg class="h-4 w-4 fill-current text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile')" wire:navigate>
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <button wire:click="logout" class="w-full text-start">
                                    <x-dropdown-link>
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </button>
                            </x-slot>
                        </x-dropdown>
                    @else
                        <div class="flex items-center gap-2">
                            @if(Route::has('login'))
                                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 transition-colors hover:bg-white/70 hover:text-slate-900">Log in</a>
                            @endif
                            @if(Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-full bg-teal-600 px-5 py-2 text-sm font-semibold text-white shadow-md shadow-teal-600/25 transition-colors hover:bg-teal-700">Registrar</a>
                            @endif
                        </div>
                    @endauth
                </div>

                <!-- Hamburger -->
                <div class="-me-1 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center rounded-xl p-2 text-slate-600 transition duration-150 ease-in-out hover:bg-white/70 focus:bg-white/70 focus:text-slate-800 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/40 sm:hidden">
            <div class="space-y-1 px-3 pt-3 pb-4">
                <a href="{{ route('dashboard') }}" wire:navigate
                    @class([
                        'flex items-center gap-3 rounded-xl px-4 py-2.5 text-base font-semibold transition-colors',
                        'bg-teal-600 text-white' => request()->routeIs('dashboard'),
                        'text-slate-700 hover:bg-white/70' => ! request()->routeIs('dashboard'),
                    ])>
                    <i class="fa-solid fa-map-location-dot w-5 text-center text-lg"></i>
                    {{ __('Mapa de Pets') }}
                </a>

                <a href="{{ route('pets.index') }}"
                    @class([
                        'flex items-center gap-3 rounded-xl px-4 py-2.5 text-base font-semibold transition-colors',
                        'bg-teal-600 text-white' => request()->routeIs('pets.index'),
                        'text-slate-700 hover:bg-white/70' => ! request()->routeIs('pets.index'),
                    ])>
                    <i class="fa-solid fa-paw w-5 text-center"></i>
                    {{ __('Pets Perdidos') }}
                </a>

                @auth
                    <a href="{{ route('minhas.publicacoes') }}"
                        @class([
                            'flex items-center gap-3 rounded-xl px-4 py-2.5 text-base font-semibold transition-colors',
                            'bg-teal-600 text-white' => request()->routeIs('minhas.publicacoes'),
                            'text-slate-700 hover:bg-white/70' => ! request()->routeIs('minhas.publicacoes'),
                        ])>
                        <i class="fa-solid fa-list-ul w-5 text-center"></i>
                        {{ __('Minhas Publicações') }}
                    </a>
                @endauth
            </div>

            <div class="border-t border-white/40 px-3 pt-4 pb-4">
                @auth
                    <div class="flex items-center gap-3 px-1">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-teal-500 to-teal-600 text-base font-semibold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div>
                            <div class="text-base font-semibold text-slate-800" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                            <div class="text-sm text-slate-500">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <a href="{{ route('profile') }}" wire:navigate class="block rounded-xl px-4 py-2.5 text-base font-medium text-slate-700 transition-colors hover:bg-white/70">
                            {{ __('Profile') }}
                        </a>

                        <button wire:click="logout" class="block w-full rounded-xl px-4 py-2.5 text-start text-base font-medium text-slate-700 transition-colors hover:bg-white/70">
                            {{ __('Log Out') }}
                        </button>
                    </div>
                @else
                    <div class="flex items-center gap-2 px-1">
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="flex-1 rounded-full border border-white/60 bg-white/50 px-4 py-2 text-center text-sm font-semibold text-slate-700 transition-colors hover:bg-white">Log in</a>
                        @endif
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="flex-1 rounded-full bg-teal-600 px-4 py-2 text-center text-sm font-semibold text-white shadow-md shadow-teal-600/25 transition-colors hover:bg-teal-700">Registrar</a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </nav>
</div>