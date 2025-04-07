@props(['status'])

@if ($status == 1)
<div class="flex items-center">
    <div class="h-2.5 w-2.5 rounded-full bg-green-500 me-2"></div>Encours
</div>
@else
<div class="flex items-center">
    <div class="h-2.5 w-2.5 rounded-full bg-red-500 me-2"></div>Remplie
</div>
@endif
