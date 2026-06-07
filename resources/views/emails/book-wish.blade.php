<x-mail::message>
# Bonjour {{ $userName }} 👋

Voici les détails du livre que vous avez partagé :

<x-mail::panel>
**{{ $book->designation }}**
- **Auteur :** {{ $book->auteur }}
- **Type :** {{ $book->type }}
- **Langue :** {{ $book->langue }}
- **Éditeur :** {{ $book->editeur }}
- **Catégorie :** {{ $book->categorie }}
- **Prix :** {{ number_format($book->prix, 2) }} MAD
- **Description :** {{ $book->description }}
</x-mail::panel>

<x-mail::button :url="route('book.show', $book->id)" color="success">
Voir le livre
</x-mail::button>

Merci d'utiliser notre bibliothèque en ligne !

Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>
