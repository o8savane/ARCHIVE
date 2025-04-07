@props([
    'role'
])

@if($role=="admin")
 <flux:badge color="blue">Administrateur</flux:badge>
 @elseif($role=="client")
 <flux:badge color="teal">Client</flux:badge>
 @elseif($role=="operateur")
 <flux:badge color="yellow">Operateur</flux:badge>
 @elseif($role=="user")
 <flux:badge color="orange">Utilisateur</flux:badge>
@endif