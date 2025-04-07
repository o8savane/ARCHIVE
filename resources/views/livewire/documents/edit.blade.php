<flux:modal name="modal-admin-document-edit" class="md:w-170" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Mise à jour des documents</flux:heading>
        </div>

        <div>
            <form wire:submit="update"  wire:ignore.self>

                <flux:input wire:model="nom" label="Nom du document" class="mb-4" placeholder="Nom" />


              <div class="mb-4">
               <flux:textarea  wire:model="description" label="Description"  placeholder="Description" class="mb-4" rows="2" />
              </div>
               
               <hr>
               <br>
    
    
                <div class="flex">
                    <flux:button type="submit" variant="primary">Enregistrer</flux:button>
                </div>
    
    
           </form>
        </div>

        <div class="my-2 border-dark">
              <iframe src="{{ Storage::url($url)}}" frameborder="0" width="100%" height="400px"></iframe>
        </div>

      

    </div>
</flux:modal>