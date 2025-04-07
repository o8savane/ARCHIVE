<flux:modal name="modal-admin-sortie" class="md:w-130" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Sortie des documents #{{ $seletedid }}</flux:heading>
        </div>

       <form wire:submit="storesortie" class="mt-2" wire:ignore.self>


            <flux:input wire:model="nom" type="text"  label="Titre" class="mb-4" placeholder="Titre" />


            <flux:input wire:model="photo" type="file"  label="Joindre le document de sortie" class="mb-4" placeholder="document" />

            <flux:textarea wire:model="description" rows="2"  label="Descrption" class="mb-4" placeholder="Description" />

            <br>
           
            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>

       </form>

       <hr>


       <iframe src="{{ Storage::url($url)}}" frameborder="0" width="100%" height="350"></iframe>

    </div>
</flux:modal>