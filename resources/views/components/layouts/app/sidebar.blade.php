<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="mr-5 flex items-center space-x-2" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
               
                <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Accueil') }}</flux:navlist.item>
                    
                @can("admin")
                  <flux:navlist.group :heading="__('Espace Administrateur')" class="grid">
                   <flux:navlist.item icon="user" :href="route('admin.clients.index')" :current="request()->routeIs('admin.clients.index')" wire:navigate>{{ __('Liste  des Clients') }}</flux:navlist.item>
                   <flux:navlist.item icon="user-group" :href="route('admin.users.index')" :current="request()->routeIs('admin.users.index')" wire:navigate>{{ __('Liste des Utilisateurs') }}</flux:navlist.item>
                   <flux:navlist.item icon="archive-box" :href="route('admin.boites.index')" :current="request()->routeIs('admin.boites.index')" wire:navigate>{{ __('Liste  des Boites') }}</flux:navlist.item>
                   <flux:navlist.item icon="folder" :href="route('admin.documents.index')" :current="request()->routeIs('admin.documents.index')" wire:navigate>{{ __('Documents Numerisés') }}</flux:navlist.item>
                   <flux:navlist.item icon="truck" :href="route('admin.sorties.index')" :current="request()->routeIs('admin.sorties.index')" wire:navigate>{{ __('Sorties des Documents') }}</flux:navlist.item>
                   <flux:navlist.item icon="computer-desktop" :href="route('admin.tickets.index')" :current="request()->routeIs('admin.tickets.index')" wire:navigate>{{ __('Liste des Demandes') }}</flux:navlist.item>
                 </flux:navlist.group>
                @endcan

                @can("operateur")
                  <flux:navlist.group :heading="__('Espace Operateur')" class="grid">
                   <flux:navlist.item icon="archive-box" :href="route('admin.boites.index')" :current="request()->routeIs('admin.boites.index')" wire:navigate>{{ __('Liste  des Boites') }}</flux:navlist.item>
                   <flux:navlist.item icon="folder" :href="route('admin.documents.index')" :current="request()->routeIs('admin.documents.index')" wire:navigate>{{ __('Documents Numerisés') }}</flux:navlist.item>
                   <flux:navlist.item icon="truck" :href="route('admin.sorties.index')" :current="request()->routeIs('admin.sorties.index')" wire:navigate>{{ __('Sorties des Documents') }}</flux:navlist.item>
                   <flux:navlist.item icon="computer-desktop" :href="route('admin.tickets.index')" :current="request()->routeIs('admin.tickets.index')" wire:navigate>{{ __('Liste des Demandes') }}</flux:navlist.item>
                 </flux:navlist.group>
                @endcan

                @can("client")
                <flux:navlist.group :heading="__('Espace Client')" class="grid">
                    <flux:navlist.item icon="users" :href="route('users.index')" :current="request()->routeIs('users.index')" wire:navigate>{{ __('Liste des Utilisateurs') }}</flux:navlist.item>
                    <flux:navlist.item icon="building-office" :href="route('agence.index')" :current="request()->routeIs('agence.index')" wire:navigate>{{ __('Liste des Agences') }}</flux:navlist.item>
                    <flux:navlist.item icon="archive-box" :href="route('boite.index')" :current="request()->routeIs('boite.index')" wire:navigate>{{ __('Liste des Boites') }}</flux:navlist.item>
                    <flux:navlist.item icon="folder" :href="route('document.index')" :current="request()->routeIs('document.index')" wire:navigate>{{ __('Doucments Numerisés') }}</flux:navlist.item>
                    <flux:navlist.item icon="computer-desktop" :href="route('tickets.index')" :current="request()->routeIs('tickets.index')" wire:navigate>{{ __('Liste des Demandes') }}</flux:navlist.item>
                </flux:navlist.group>
                @endcan

                @can("user")
                <flux:navlist.group :heading="__('Espace Utilisateur')" class="grid">
                    <flux:navlist.item icon="archive-box" :href="route('boite.index')" :current="request()->routeIs('boite.index')" wire:navigate>{{ __('Liste des Boites') }}</flux:navlist.item>
                    <flux:navlist.item icon="folder" :href="route('document.index')" :current="request()->routeIs('document.index')" wire:navigate>{{ __('Doucments Numerisés') }}</flux:navlist.item>
                    <flux:navlist.item icon="computer-desktop" :href="route('tickets.index')" :current="request()->routeIs('tickets.index')" wire:navigate>{{ __('Liste des Demandes') }}</flux:navlist.item>
                </flux:navlist.group>
                @endcan
                 
              
               
               

            </flux:navlist>

            <flux:spacer />

          

            <!-- Desktop User Menu -->
            <flux:dropdown position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Parametres') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Se déconnexion') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
