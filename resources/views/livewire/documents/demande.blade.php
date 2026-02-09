<flux:modal name="modal-ticket-create" class="md:w-120" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Demande de document</flux:heading>
        </div>
        <hr>

       <form wire:submit="demandestore" class="mt-2" wire:ignore.self>


            <flux:textarea wire:model="description" type="text"  label="Description" class="mb-3" placeholder="Desciption" />

           
              <br>
           
            <flux:spacer  class="mb-3"/>


            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

       <hr>

       <iframe src="{{ Storage::url($url)}}" frameborder="0" width="100%" height="500"></iframe>

    </div>
</flux:modal>