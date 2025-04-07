<flux:modal name="modal-user-edit" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Mise à jour utilisateur</flux:heading>
        </div>

       <form wire:submit="update"  wire:ignore.self>


            <flux:input wire:model="name" label="Nom" class="mb-4" placeholder="Nom" />

            <flux:input wire:model="email" label="Email" class="mb-4" placeholder="Email" />
            
            <flux:select wire:model="role" size="sm" label="Role" class="mb-4" placeholder="Role..." >
              <flux:select.option value="admin">Administrateur</flux:select.option>
              <flux:select.option value="user">Utilisateur</flux:select.option>
              <flux:select.option value="operateur">Operateur</flux:select.option>
              <flux:select.option value="client">Client</flux:select.option>
           </flux:select>

           <flux:select wire:model="client" size="sm" label="Client" class="mb-3" placeholder="Client..." >
            @if($clients)
            @foreach ($clients as $client)
              <flux:select.option value="{{ $client->id }}">{{ $client->nom }}</flux:select.option>
             @endforeach
             @endif
          </flux:select>
           
            <flux:spacer  class="mb-3"/>

            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


       </form>

    </div>
</flux:modal>