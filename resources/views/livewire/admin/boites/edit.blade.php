<flux:modal name="modal-admin-boite-edit" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Mise à jour de la boite</flux:heading>
        </div>

       <form wire:submit="update"  wire:ignore.self>


            <flux:input wire:model="entrepot" label="Nom de l'entrepot" class="mb-4" placeholder="Nom de l'entrepot" />


            <flux:input wire:model="position" label="Emplacement de la boite" class="mb-4" placeholder="Empplacement de la Boite" />

            

              <br>
              <flux:spacer  class="mb-3"/>


            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>