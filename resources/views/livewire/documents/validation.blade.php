<flux:modal name="modal-admin-document-validation" class="md:w-200" variant="flyout" >
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Informations du documents </flux:heading>
        </div>

        @if($document)

        <ul class="w-full text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            <li class="w-full px-4 py-4 border-b border-gray-200 rounded-t-lg dark:border-gray-600">Nom : {{ $document->nom }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Client : {{ $document->client->nom }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Date : {{ $document->created_at->format('d/m/Y') }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">
                

                <a href="#" wire:click="reception({{ $document->id }} )" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                    <flux:button variant="primary" icon="archive-box-arrow-down">Valider la réception</flux:button>
                </a>

            </li>
        </ul>


         <iframe src="{{ Storage::url($document->url)}}" frameborder="0" width="100%" height="500"></iframe>
        @endif
        
        <hr>
        <br>

        

    </div>
</flux:modal>