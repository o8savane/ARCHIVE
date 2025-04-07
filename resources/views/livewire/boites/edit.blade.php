<flux:modal name="modal-boite-edit" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Mise à jour de la boite</flux:heading>
        </div>

       <form wire:submit="update"  wire:ignore.self>


            <flux:input wire:model="numero" label="Numero de la boite" class="mb-4" placeholder="Numero de la boite" />

            <flux:select wire:model.live="agence"  label="Agence" class="mb-3" placeholder="Agence..." >
                @if($agences)
                @foreach ($agences as $line)
                  <flux:select.option value="{{ $line->id }}">{{ $line->nom }}</flux:select.option>
                 @endforeach
                 @endif
              </flux:select>

              <br>
              <flux:spacer  class="mb-3"/>


            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>