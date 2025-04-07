@props(['status','id'])

@if ($status == 1)
    <div class="h-2.5 w-2.5 rounded-full bg-green-500 me-2"></div>
    <flux:switch wire:click="status({{ $id }})" checked/>
@else
    <div class="h-2.5 w-2.5 rounded-full bg-red-500 me-2"></div>
    <flux:switch wire:click="status({{ $id }})"/>
@endif
