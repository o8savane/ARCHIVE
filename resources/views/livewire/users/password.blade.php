<flux:modal name="modal-user-client-password" class="min-w-[22rem]">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Réinitilisation mot de passe</flux:heading>
            <flux:text class="mt-2">
                <p>Voulez-vous Réinitilisation le mot de passe ?</p>
            </flux:text>
        </div>
        <div class="flex gap-2 justify-between items-center">
            <form wire:submit="changerpassword"  wire:ignore.self>
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Annuler</flux:button>
            </flux:modal.close>
            <flux:button type="submit" variant="danger">Réinitilisation</flux:button>
            </form>
        </div>
    </div>
</flux:modal>