<flux:modal name="modal-client-show" variant="flyout" class="md:w-80">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Information du client </flux:heading>
        </div>

        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">

          @if($client)
           
          <ul class="w-full text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            <li class="w-full px-4 py-4 border-b border-gray-200 rounded-t-lg dark:border-gray-600">Nom : {{ $client->nom }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Email : {{ $client->email }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Adresse : {{ $client->adresse }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Contact : {{ $client->contact }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Eregistré le  : {{ $client->created_at->format('d/m/Y') }}</li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">
                Actif ?   :  
                @if($client->status==1)
                <flux:badge color="green">Oui</flux:badge>
               @else
               <flux:badge color="danger">Non</flux:badge>
               @endif
            </li>
            <li class="w-full px-4 py-4 border-b border-gray-200 dark:border-gray-600">Eregistré par  :  <flux:badge color="orange">{{ $client->user->name }}</flux:badge></li>
        </ul>
        

          @endif
        </table>

    </div>
</flux:modal>