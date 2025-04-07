<flux:modal name="modal-admin-boite-show" variant="flyout" class="md:w-100">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Detaille de la Boite </flux:heading>
        </div>

       @if($boite)
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                
                  <tr
                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                           Id
                        </th>
                        <td class="px-6 py-4">
                            <flux:badge color="dark" >
                             {{ $boite->id }}
                            </flux:badge>
                        </td>
        
                    </tr>

                    <tr
                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            Numero
                        </th>
                        <td class="px-6 py-4">
                            <flux:badge color="green" >
                             {{ $boite->numero }}
                            </flux:badge>
                        </td>
                    </tr>

                    <tr
                      class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        Description
                    </th>
                    <td class="px-6 py-4">
                        {{ $boite->description }}
                    </td>
                   </tr>

                   <tr
                      class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        Entrepot
                    </th>
                    <td class="px-6 py-4">
                        {{ $boite->entrepot }}
                    </td>
                   </tr>

                   <tr
                   class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                 <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                     Position
                 </th>
                 <td class="px-6 py-4">
                     {{ $boite->position }}
                 </td>
                </tr>

                <tr
                class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
              <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                  Client
              </th>
              <td class="px-6 py-4">
                <flux:badge color="green" >
                  {{ $boite->client->nom }}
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
               {{ $boite->user->name }}
            </flux:badge>
           </td>
          </tr>

          <tr
          class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
            Agence
        </th>
        <td class="px-6 py-4">
            <flux:badge color="blue" >
            {{ $boite->agence->nom }}
           </flux:badge>
        </td>
       </tr>

       <tr
          class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
            Enregistré
        </th>
        <td class="px-6 py-4">
            {{ $boite->created_at->format('d/m/Y') }}
        </td>
       </tr>

       <tr
          class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
            Status
        </th>
        <td class="px-6 py-4">
            <x-boite-status status="{{ $boite->status }}" />
        </td>
       </tr>


       
                  
            </table>
        </div>
       @endif



    </div>
</flux:modal>
