<flux:modal name="modal-client-create" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Nouveau client</flux:heading>
        </div>

       <form wire:submit="store"  wire:ignore.self>


            <flux:input wire:model="nom" label="Nom" class="mb-3" placeholder="Nom" />

            <flux:input wire:model="email" label="Email" class="mb-3" placeholder="Email" />

            <flux:input wire:model="adresse" label="Adresse" class="mb-3"    placeholder="Contact" />

            <flux:input wire:model="contact" label="Contact" class="mb-3"   placeholder="Contact" />
           
            <flux:spacer  class="mb-3"/>

            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>