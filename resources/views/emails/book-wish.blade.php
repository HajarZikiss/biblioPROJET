<x-mail::message>
# Bonjour {{ $userName }} 👋

Vous avez ajouté le livre suivant à votre liste de souhaits :

<x-mail::panel>
**{{ $book->designation }}**
- **Auteur :** {{ $book->auteur }}
- **Type :** {{ $book->type }}
- **Prix :** {{ number_format($book->prix, 2) }} MAD
</x-mail::panel>

<x-mail::button :url="route('book.show', $book->id)" color="success">
Voir le livre
</x-mail::button>

Merci d'utiliser notre bibliothèque en ligne !

Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>
