<flux:modal name="modal-user-client-create" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Nouveau Utilisateur</flux:heading>
        </div>

       <form wire:submit="store"  wire:ignore.self>


            <flux:input wire:model="name" label="Nom" class="mb-3" placeholder="Nom" />

            <flux:input wire:model="email" label="Email" class="mb-3" placeholder="Email" />

            <flux:input wire:model="password" label="Mot de passe" class="mb-3"  type="password"  placeholder="Mot de passe" />

            <flux:input wire:model="password_confirmation" label="Confirmation mot de passe" class="mb-3"  type="password"  placeholder="Confirmation mot de passe" />
            
           
            <flux:spacer  class="mb-3"/>

            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>