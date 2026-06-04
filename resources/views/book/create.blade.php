@extends('layouts.app')

@section('title', __('Créer un livre'))

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-50 to-blue-50 flex items-center justify-center px-4 py-12">

        <div class="w-full max-w-lg">

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8">

                <!-- Title -->
                <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">
                    {{ __('Créer un livre') }}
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


                <form action="{{ route('book.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label class="text-sm font-medium text-gray-600">{{ __('Titre') }}</label>
                        <input type="text" name="designation" value="{{ old('designation') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2
       focus:border-blue-500 focus:ring-1 focus:ring-blue-500
       outline-none">
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-600">{{ __('Auteur') }}</label>
                        <input type="text" name="auteur" value="{{ old('auteur') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2
       focus:border-blue-500 focus:ring-1 focus:ring-blue-500
       outline-none">
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-600">{{ __('Type') }}</label>
                        <input type="text" name="type" value="{{ old('type') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2
       focus:border-blue-500 focus:ring-1 focus:ring-blue-500
       outline-none">
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-600">{{ __('Prix MAD') }}</label>
                        <input type="number" step="0.01" name="prix" value="{{ old('prix') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2
       focus:border-blue-500 focus:ring-1 focus:ring-blue-500
       outline-none">
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-600">{{ __('Description') }}</label>
                        <textarea name="description" rows="3"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2
       focus:border-blue-500 focus:ring-1 focus:ring-blue-500
       outline-none">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-600">{{ __('Couverture') }}</label>
                        <input type="file" name="cover"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
                    </div>

                    <div class="flex items-center justify-between pt-4">
                        <a href="{{ route('book.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
                            {{ __('Retour') }}
                        </a>

                        <button type="submit"
                            class="bg-gradient-to-r from-pink-500 to-blue-500 text-white px-6 py-2 rounded-full hover:opacity-90">
                            {{ __('Enregistrer') }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
