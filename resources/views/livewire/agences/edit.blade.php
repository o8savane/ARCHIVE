<flux:modal name="modal-agence-edit" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Mise à jour agence</flux:heading>
        </div>

       <form wire:submit="update"  wire:ignore.self>


            <flux:input wire:model="nom" label="Nom" class="mb-4" placeholder="Nom" />


            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>