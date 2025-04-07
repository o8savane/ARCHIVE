<flux:modal name="modal-boite-user" class="md:w-150" variant="flyout">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Autorisation Boite :  <flux:badge color="orange" > {{ $numero }} </flux:badge> </flux:heading>
        </div>

        <div class="mb-1">
            <x-flash-message />
         </div>


        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                @if($users)
                @foreach ($users as $line)
                 <tr
                        class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                        <th scope="row" class="px-6 py-5 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $line->name }}  ( {{ $line->email }} )
                        </th>
                        <td class="px-6 py-5">
                            @if($line->isboiteuser($seletedid))
                             <flux:switch wire:click="autorisationsave({{ $line->id }})" checked label="Accès à la Boite ?" />
                           @else
                           <flux:switch wire:click="autorisationsave({{ $line->id }})" label="Accès à la Boite ?" />
                           @endif
                        </td>
        
                  </tr>
                @endforeach
                @endif
    
                </tr>

                   
            </table>

        </div>

    </div>
</flux:modal>