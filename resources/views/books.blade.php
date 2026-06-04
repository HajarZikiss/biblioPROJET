@extends('layouts.app')
@section('title',"books")
@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-gray-900">{{ __('Rechercher un Livre') }}</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

                <!-- Left content (Filters) -->
                <aside class="col-span-1">
                    <form id="filter-form" action="{{ route('books') }}" method="GET" class="bg-white p-6 rounded-lg border border-gray-200 shadow-md space-y-8">
                        <input type="hidden" name="sort" id="sort-hidden" value="{{ request('sort') }}">
                        
                        <div class="flex items-center justify-between border-b border-gray-200 pb-4">
                            <h4 class="text-xl font-semibold text-gray-800">{{ __('Filtrer les livres') }}</h4>
                            <a href="{{ route('books') }}" class="text-sm text-blue-600 hover:underline">{{ __('Réinitialiser') }}</a>
                        </div>

                        <!-- Keyword Search -->
                        <div>
                            <h5 class="font-semibold text-gray-800 mb-3">{{ __('Recherche') }}</h5>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('Rechercher...') }}" class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
                        </div>

                        <!-- Categories -->
                        <div>
                            <h5 class="font-semibold text-gray-800 mb-3">{{ __('Categories') }}</h5>
                            <select name="category" onchange="this.form.submit()" class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
                                <option value="">{{ __('Tout') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ __($cat) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Type -->
                        <div>
                            <h5 class="font-semibold text-gray-800 mb-3">{{ __('Type') }}</h5>
                            <div class="space-y-2">
                                @foreach($types as $type)
                                    <label class="flex items-center text-gray-600">
                                        <input type="checkbox" name="type[]" value="{{ $type }}" onchange="this.form.submit()" {{ is_array(request('type')) && in_array($type, request('type')) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ms-2">{{ __($type) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition text-sm">
                            {{ __('Filtrer') }}
                        </button>
                    </form>
                </aside>

                <!-- Right content (Book List) -->
                <div class="col-span-1 lg:col-span-3">
                    <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                        <span class="text-gray-600">{{ $books->total() }} {{ __('Livres trouvés') }}</span>
                        <div class="flex items-center">
                            <span class="text-gray-600 me-2">{{ __('Trier par:') }}</span>
                            <select name="sort" onchange="document.getElementById('sort-hidden').value = this.value; document.getElementById('filter-form').submit();" class="bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2">
                                <option value="" {{ request('sort') == '' ? 'selected' : '' }}>{{ __('None') }}</option>
                                <option value="Date" {{ request('sort') == 'Date' ? 'selected' : '' }}>{{ __('Date') }}</option>
                                <option value="Prix" {{ request('sort') == 'Prix' ? 'selected' : '' }}>{{ __('Prix') }}</option>
                                <option value="Titre" {{ request('sort') == 'Titre' ? 'selected' : '' }}>{{ __('Titre') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-6">
                        @forelse ($books as $book)
                            <!-- Single Book Item -->
                            <div class="bg-white rounded-lg p-4 flex items-center justify-between border border-gray-200 shadow-sm hover:shadow-lg transition">
                                <div class="flex items-center">
                                    <img src="{{ asset('covers/' . $book->cover) }}" alt="{{ $book->designation }} Cover" class="w-20 h-auto object-cover rounded-md me-4" onerror="this.src='{{ asset('covers/no_cover.jpg') }}'">
                                    <div>
                                        <a href="{{ route('book.show', $book->id) }}" class="text-lg font-semibold text-gray-900 hover:text-blue-600">{{ $book->designation }}</a>
                                        <ul class="flex flex-wrap gap-x-4 text-sm text-gray-500 mt-1">
                                            <li>{{ $book->categorie }}</li>
                                            <li>{{ $book->type }}</li>
                                            <li>{{ __('par') }} {{ $book->auteur }}</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="text-right ltr:text-right rtl:text-left">
                                    <a href="{{ route('book.show', $book->id) }}" class="text-blue-600 hover:underline">{{ __('Détails') }}</a>
                                    <span class="block text-lg font-semibold text-gray-900 mt-1">{{ number_format($book->prix, 2) }} MAD</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500 py-8">{{ __('Aucun livre trouvé.') }}</p>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $books->links('partials.pagination') }}
                    </div>
                </div>
            </div>
        </div>
        
@endsection
        