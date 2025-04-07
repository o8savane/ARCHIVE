<flux:modal name="modal-admin-document-boite" class="md:w-140" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Changer la Boite du Document</flux:heading>
        </div>

        <div>
            <form wire:submit="changerboite"  wire:ignore.self>


                <flux:select wire:model="client"  searchable wire:change="chargerAgence()" size="sm" label="Liste des client" class="mb-4" placeholder="Listes des clients..." >
                    @if($clients)
                    @foreach ($clients as $client)
                      <flux:select.option value="{{ $client->id }}">{{ $client->nom }}</flux:select.option>
                     @endforeach
                     @endif
                  </flux:select>

                  @if($agences)
                  <flux:select  wire:model="agence" wire:change="chargerBoite()" size="sm" label="Liste des agence" class="mb-4" placeholder="Liste des agences..." >
                    @foreach ($agences as $agence)
                      <flux:select.option value="{{ $agence->id }}">{{ $agence->nom }}</flux:select.option>
                     @endforeach
                  </flux:select>
                  @endif

                  @if($boites)
                  <flux:select wire:model="boite"   size="sm" label="Liste des boites" class="mb-4" placeholder="Liste des boites..." >
                    @foreach ($boites as $boite)
                      <flux:select.option value="{{ $boite->id }}">{{ $boite->numero }}</flux:select.option>
                     @endforeach
                  </flux:select>
                  @endif

               @if($boites)
               <hr>
               <br>
                <div class="flex">
                    <flux:button type="submit" variant="primary">Enregistrer</flux:button>
                </div>
                @endif
    
           </form>
        </div>


        <div class="my-2 border-dark">
            <iframe src="{{ Storage::url($url)}}" frameborder="0" width="100%" height="400px"></iframe>
      </div>

      
      

    </div>
</flux:modal>