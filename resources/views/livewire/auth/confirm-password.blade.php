<div class="flex flex-col gap-6">
    <x-auth-header
        :title="__('Confirmez le mot de passe')"
        :description="__("Ceci est une zone sécurisée de l'application. Veuillez confirmer votre mot de passe avant de continuer.")"
    />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="confirmPassword" class="flex flex-col gap-6">
        <!-- Password -->
        <flux:input
            wire:model="password"
            :label="__('Mot de Passe')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('Confirmation Mot de Password')"
        />

        <flux:button variant="primary" type="submit" class="w-full">{{ __('Confirmer') }}</flux:button>
    </form>
</div>
