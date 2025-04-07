<flux:modal name="modal-document-client-create" class="md:w-100" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Numerisation des documents</flux:heading>
        </div>

        <div>
            <form wire:submit="store"  wire:ignore.self>

                <flux:input wire:model="photos" type="file" multiple label="Joindre les documents" class="mb-4" placeholder="document" />

               <hr>
               <br>
    
    
                <div class="flex">
                    <flux:button type="submit" variant="primary">Enregistrer</flux:button>
                </div>
    
    
           </form>
        </div>

      

    </div>
</flux:modal>