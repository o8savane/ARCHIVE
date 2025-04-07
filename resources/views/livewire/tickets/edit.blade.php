<flux:modal name="modal-ticket-edit" class="w-150 md:w-150" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Mise à jour des documents</flux:heading>
        </div>

        <div>
            <form wire:submit="update"  wire:ignore.self>

              <flux:input wire:model="nom" type="text" multiple label="Nom" class="mb-3" placeholder="Nom" />

              <flux:textarea rows="3" wire:model="description" type="text" multiple label="Description" class="mb-3" placeholder="Desciption" />

    
               <hr>
               <br>
    
    
                <div class="flex">
                    <flux:button type="submit" variant="primary">Enregistrer</flux:button>
                </div>
    
    
           </form>
        </div>


    </div>
</flux:modal>