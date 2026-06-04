@extends('layouts.app')

@section('title', 'Modifier le livre')

@section('content')
    <div class="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-xl">

            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">
                Modifier le livre
            </h2>
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('book.update', $book->id) }}" method="POST" enctype="multipart/form-data"
                class="bg-white p-8 rounded-2xl shadow-lg space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="text-sm text-gray-600">Titre</label>
                    <input type="text" name="designation" value="{{ old('designation', $book->designation) }}"
                        class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Auteur</label>
                    <input type="text" name="auteur" value="{{ old('auteur', $book->auteur) }}"
                        class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">{{ old('description', $book->description) }}</textarea>
                </div>

                <div>
                    <label class="text-sm text-gray-600">Prix</label>
                    <input type="number" step="0.01" name="prix" value="{{ old('prix', $book->prix) }}"
                        class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Type</label>
                    <input type="text" name="type" value="{{ old('type', $book->type) }}"
                        class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Couverture</label>
                    <input type="file" name="cover"
                        class="w-full mt-1 px-3 py-2 border border-gray-300 rounded-lg bg-gray-50">

                    @if ($book->cover)
                        <img src="{{ asset('covers/' . $book->cover) }}" class="mt-3 w-24 rounded-lg shadow">
                    @endif
                </div>

                <div class="flex justify-between items-center pt-4">
                    <a href="{{ route('book.index') }}" class="text-gray-500 hover:text-blue-600">
                        Retour
                    </a>

                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                        Mettre à jour
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
