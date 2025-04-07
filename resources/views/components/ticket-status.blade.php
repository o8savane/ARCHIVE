@props(['status'])

@if ($status == 1)
<div class="flex items-center">
    <div class="h-2.5 w-2.5 rounded-full bg-green-500 me-2"></div>Fermé
</div>
@elseif ($status == 2)
<div class="flex items-center">
    <div class="h-2.5 w-2.5 rounded-full bg-blue-500 me-2"></div>Oui
</div>
@else
<div class="flex items-center">
    <div class="h-2.5 w-2.5 rounded-full bg-red-500 me-2"></div> Non
</div>
@endif
