@extends('layouts.app')
@section('title', $book->designation)
@section('content')
    <div class="py-12 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('book.index') }}"
                    class="inline-flex items-center text-blue-600 hover:text-blue-800 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Retour à la liste
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="md:flex">
                    <!-- Book Cover -->
                    <div class="md:w-1/3 bg-gray-100">
                        <img src="{{ asset('covers/' . $book->cover) }}" alt="book cover"
                            class="w-full h-full object-cover"
                            onerror="this.src='{{ asset('covers/no_cover.jpg') }}'">
                    </div>

                    <!-- Book Details -->
                    <div class="md:w-2/3 p-8">
                        <div class="mb-6">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->designation }}</h1>
                            <p class="text-xl text-blue-600 font-semibold">{{ $book->auteur }}</p>
                        </div>

                        <div class="space-y-4 mb-8">
                            <!-- Description -->
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Description</h3>
                                <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                            </div>

                            <!-- Info Grid -->
                            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-200">
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Type</h3>
                                    <p class="text-gray-900">{{ $book->type }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Langue</h3>
                                    <p class="text-gray-900">{{ $book->langue }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Éditeur</h3>
                                    <p class="text-gray-900">{{ $book->editeur }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Catégorie</h3>
                                    <p class="text-gray-900">{{ $book->categorie }}</p>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Prix</h3>
                                    <p class="text-2xl font-bold text-green-600">{{ number_format($book->prix, 2) }} MAD
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col gap-4">
                            <button type="button"
                                class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5"
                                onclick="alert('{{ __('Achat en cours de développement !') }}')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
                                </svg>
                                {{ __('Acheter') }} - {{ number_format($book->prix, 2) }} MAD
                            </button>

                            <form action="{{ route('book.sendWish', $book->id) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    {{ __('Details') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
