<flux:modal name="modal-agence-create" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Nouvelle Agence</flux:heading>
        </div>

       <form wire:submit="store"  wire:ignore.self>


            <flux:input wire:model="nom" label="Nom" class="mb-3" placeholder="Nom" />
           
            <flux:spacer  class="mb-3"/>

            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>