<section class="w-full">
<div class="flex items-center justify-between mb-2">
    <div class="flex items-center">
        <flux:icon icon="folder"  variant="solid" />
        <flux:heading size="xl" level="1" >{{ __('Liste des documents') }}</flux:heading>
    </div>
    <div>
  
        @include('livewire.admin.documents.edit')
        @include('livewire.admin.documents.show')
        @include('livewire.admin.documents.validation')
        @include('livewire.admin.documents.boite')
        @include('livewire.admin.documents.sortie')

    </div>
</div>

<flux:separator variant="subtle" />
<br>

<div class="mb-1">
    <x-flash-message />
 </div>

<div class="overflow-x-auto mt-4">

    <div class="flex flex-column sm:flex-row flex-wrap space-y-4 sm:space-y-0 items-center justify-between pb-4">
         
       <div class="border-0">
        <flux:select wire:model.live="perPage" size="sm" placeholder="Afficher par...">
            <flux:select.option>5</flux:select.option>
            <flux:select.option>10</flux:select.option>
            <flux:select.option>50</flux:select.option>
            <flux:select.option>100</flux:select.option>
            <flux:select.option>500</flux:select.option>
       </flux:select>
       </div>

       <div>
        <label for="table-search" class="sr-only">Rechercher</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 rtl:inset-r-0 rtl:right-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
            </div>
            <input type="text" wire:model.live="search" id="table-search" class="block p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Rechercher...">
        </div>
       </div>
         
    </div>
   
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    #
                </th>
                <th scope="col" class="px-6 py-3">
                    Client
                </th>
                <th scope="col" class="px-6 py-3">
                    Nom document
                </th>
                <th scope="col" class="px-6 py-3">
                    Boite
                </th>
                <th scope="col" class="px-6 py-3">
                    Reçu ?
                </th>
                <th scope="col" class="px-6 py-3">
                    Date
                </th>
                <th scope="col" class="px-6 py-3">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody>

            @forelse ($documents as $document)
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                <td scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{ $document->id }}
                </td>

                <td class="px-6 py-4 font-bold">
                    <flux:badge color="blue" >
                    {{  $document->client->nom }}
                    </flux:badge>
                 </td>
               
                <td class="px-6 py-4">
                    <a href="#" wire:click="show({{ $document->id }})">
                        {{ $document->nom }}
                    </a>
                </td>

                
                 <td class="px-6 py-4">
                    <flux:badge color="green" >
                        {{ $document->boite ==null ? "" : $document->boite->numero }}
                     </flux:badge>
                 </td>
               
                 <td class="px-6 py-4 flex items-center">
                    <x-document-status  status=" {{ $document->status }}" />
                        @if($document->status==0)
                        <a href="#" wire:click="validation({{ $document->id }})" >
                        <flux:icon icon="check-circle" class="mx-2"></flux:icon>
                       </a>
                       @endif
                 </td>

                 <td class="px-6 py-4">
                        {{ $document->created_at->format('d/m/Y à H:i') }}
                 </td>
               
                <td style="width:120px">

                    <a href="#" title="Editer les information"  wire:click="edit({{ $document->id }})" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                        <flux:badge color="green" icon="pencil"></flux:badge>
                    </a>

                    <a href="#" title="Ajouter dans la boite"  wire:click="boitedocument({{ $document->id }})" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                        <flux:badge color="orange"  icon="archive-box"></flux:badge>
                    </a>

                    <a href="#" title="Sortie de dossiers"  wire:click="sortiecreate({{ $document->id }})" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                        <flux:badge color="blue"  icon="folder"></flux:badge>
                    </a>


                </td>
            </tr>
            @empty
                 <p>Aucune données dans la table</p>
            @endforelse
        </tbody>
    </table>
    <div class="my-4">
        {{ $documents->links() }}
    </div>
</div>

    

</section>