<flux:modal name="modal-user-create" class="md:w-150">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Nouveau Utilisateur</flux:heading>
        </div>

        <form wire:submit="store" wire:ignore.self>


            <flux:input wire:model="name" label="Nom" class="mb-3" placeholder="Nom" />

            <flux:input wire:model="email" label="Email" class="mb-3" placeholder="Email" />

            <flux:input wire:model="password" label="Mot de passe" class="mb-3" type="password"
                placeholder="Mot de passe" />

            <flux:input wire:model="password_confirmation" label="Confirmation mot de passe" class="mb-3"
                type="password" placeholder="Confirmation mot de passe" />

            <flux:select wire:model="role" size="sm" label="Role" class="mb-3" placeholder="Role...">


                <flux:select.option value="admin">
                    <div class="flex items-center gap-2">
                        <flux:icon.shield-check variant="mini" class="text-zinc-400" /> Administrateur
                    </div>
                </flux:select.option>

                <flux:select.option value="user">
                    <div class="flex items-center gap-2">
                        <flux:icon.shield-check variant="mini" class="text-zinc-400" /> Utilisateur
                    </div>
                </flux:select.option>

                <flux:select.option value="operateur">
                    <div class="flex items-center gap-2">
                        <flux:icon.shield-check variant="mini" class="text-zinc-400" /> Operateur
                    </div>
                </flux:select.option>

                <flux:select.option value="client">
                    <div class="flex items-center gap-2">
                        <flux:icon.shield-check variant="mini" class="text-zinc-400" /> Client
                    </div>
                </flux:select.option>

                
            </flux:select>

            <flux:select wire:model="client" size="sm" label="Client" class="mb-3" placeholder="Client...">
                @if ($clients)
                    @foreach ($clients as $client)
                        <flux:select.option value="{{ $client->id }}">{{ $client->nom }}</flux:select.option>
                    @endforeach
                @endif
            </flux:select>

            <flux:spacer class="mb-3" />

            <div class="flex">
                <flux:button type="submit" variant="primary">Enregistrer</flux:button>
            </div>


        </form>

    </div>
</flux:modal>
