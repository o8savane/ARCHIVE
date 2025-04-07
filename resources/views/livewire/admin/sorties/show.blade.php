<flux:modal name="modal-sortie-admin-show" class="md:w-150" variant="flyout" >
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Sortie de la document </flux:heading>
        </div>


        @if($sortie)

        <ul class="w-full text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            <li class="w-full px-4 py-4 border-b border-gray-200 rounded-t-lg dark:border-gray-600">Nom : {{ $sortie->nom }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Document : {{ $sortie->document->nom }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Description : {{ $sortie->description }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Client : {{ $sortie->client->nom }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Date : {{ $sortie->created_at->format('d/m/Y') }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Enregistré par : {{ $sortie->user->name }}</li>
           
        </ul>


         <iframe src="{{ Storage::url($sortie->url)}}" frameborder="0" width="100%" height="500"></iframe>

        @endif

       
    </div>
</flux:modal>