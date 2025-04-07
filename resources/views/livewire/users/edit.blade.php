<flux:modal name="modal-user-client-edit" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Mise à jour utilisateur</flux:heading>
        </div>

       <form wire:submit="update"  wire:ignore.self>


            <flux:input wire:model="name" label="Nom" class="mb-4" placeholder="Nom" />

            <flux:input wire:model="email" label="Email" class="mb-4" placeholder="Email" />
            
           
            <flux:spacer  class="mb-3"/>

            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>