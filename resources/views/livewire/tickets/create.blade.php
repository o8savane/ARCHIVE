<flux:modal name="modal-ticket-create" class="md:w-120" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Nouveau Ticket</flux:heading>
        </div>

       <form wire:submit="store" class="mt-2" wire:ignore.self>


            <flux:input wire:model="nom" type="text" multiple label="Nom" class="mb-3" placeholder="Nom" />

            <flux:textarea wire:model="description" type="text"  label="Description" class="mb-3" placeholder="Desciption" />

           
              <br>
           
            <flux:spacer  class="mb-3"/>


            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>