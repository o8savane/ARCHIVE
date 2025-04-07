<flux:modal name="modal-ticket-admin-show" class="md:w-150" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Informations du Ticket </flux:heading>
        </div>

        @if($ticket)
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                
                  <tr
                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                           Numero
                        </th>
                        <td class="px-6 py-4">
                            <flux:badge color="dark" >
                             {{ $ticket->id }}
                            </flux:badge>
                        </td>
        
                    </tr>

                    <tr
                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            Titre
                        </th>
                        <td class="px-6 py-4">
                             {{ $ticket->nom }}
                        </td>
                    </tr>

                    <tr
                      class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        Description
                    </th>
                    <td class="px-6 py-4">
                        {{ $ticket->description }}
                    </td>
                   </tr>

                <tr
                class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
              <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                  Entreprise
              </th>
              <td class="px-6 py-4">
                <flux:badge color="green" >
                  {{ $ticket->client->nom }}
                </flux:badge>
              </td>
             </tr>

             <tr
             class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
           <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
               Créer par
           </th>
           <td class="px-6 py-4">
            <flux:badge color="orange" >
               {{ $ticket->user->name }}
            </flux:badge>
           </td>
          </tr>

        
       <tr
          class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
            Enregistré
        </th>
        <td class="px-6 py-4">
            {{ $ticket->created_at->format('d/m/Y à H:i') }}
        </td>
       </tr>

       <tr
          class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
            Status
        </th>
        <td class="px-6 py-4">
            <x-ticket-status status="{{ $ticket->status }}" />
        </td>
       </tr>

      </table>
        </div>

        <div class="my-4">
            @if($ticket->status==0)
            <flux:switch wire:click="reception({{ $ticket->id }})" align="left" label="Reception de la demande ?" />
            @elseif($ticket->status==2)
            <flux:switch wire:click="cloture({{ $ticket->id }})" align="left" label="Cloturer le ticket ?" />
            @endif
        </div>
       @endif
        

    </div>
</flux:modal>