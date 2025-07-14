<x-mail::message>
# Statut du courrier modifié

Bonjour,

Le statut du courrier **{{ $courrier->reference }}** a changé.

- **Objet :** {{ $courrier->objet }}
- **Ancien statut :** {{ $oldStatus }}
- **Nouveau statut :** {{ $newStatus }}
- **Date de réception :** 
@if($courrier->date_reception && $courrier->date_reception instanceof \Carbon\Carbon)
    {{ $courrier->date_reception->format('d/m/Y') }}
@else
    -
@endif

<x-mail::button :url="url('/courriers/' . $courrier->id)">
Voir le courrier
</x-mail::button>

Merci,<br>
{{ config('app.name') }}
</x-mail::message>
