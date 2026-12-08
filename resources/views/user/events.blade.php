@extends('layouts.app')

@section('title', 'Événements')

@section('content')


<div class="relative w-full h-64 lg:h-96 mb-8 rounded-lg overflow-hidden">
    <img src="{{ asset('storage/events/accc.jpg') }}"
         alt="Hero Banner"
         class="w-full h-full object-cover brightness-75">
    <div class="absolute inset-0 flex items-center justify-center">
        <h1 class="text-white text-3xl lg:text-5xl font-bold uppercase text-center px-4">
            MADE FOR THOSE WHO DO
        </h1>
    </div>
</div>


<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-6 gap-4">
    <h2 class="text-3xl font-bold text-gray-800">
        Upcoming <span class="text-purple-600">Events</span>
    </h2>

    <form method="GET" action="{{ route('user.events') }}" class="flex gap-4 flex-wrap w-full lg:w-auto">
        <input type="text" name="search" placeholder="Rechercher un événement..."
               value="{{ request('search') }}"
               class="border border-gray-300 rounded px-4 py-2 flex-1 min-w-[200px]">

        <select name="category_id" class="border border-gray-300 rounded px-4 py-2">
            <option value="">Les catégories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded hover:bg-purple-700">
            Rechercher
        </button>
        <a href="{{ route('user.events') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
            Réinitialiser
        </a>
    </form>
</div>

@if($events->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($events as $event)
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                @if($event->image)
                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-300 flex items-center justify-center">
                        <span class="text-gray-500">Aucune image</span>
                    </div>
                @endif

                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2 py-1 rounded">
                            {{ $event->category->name }}
                        </span>
                        <span class="text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y, H:i') }} {{-- CORRECTED DATE --}}
                        </span>
                    </div>

                    <h3 class="text-xl font-bold mb-2">{{ $event->title }}</h3>
                    <p class="text-gray-600 mb-2 line-clamp-2">{{ Str::limit($event->description, 100) }}</p>
                    <p class="text-sm text-gray-500 mb-2"><strong>Lieu:</strong> {{ $event->location }}</p>
                    <p class="text-sm text-gray-500 mb-2"><strong>Prix:</strong> {{ number_format($event->price, 2) }} €</p> {{-- PRICE ADDED --}}
                    <p class="text-sm text-gray-500 mb-4"><strong>Places restantes:</strong> {{ $event->available_spots }}</p>
                    @if($event->available_spots <= 0)
                        <span class="inline-block bg-red-100 text-red-700 text-sm font-semibold px-3 py-1 rounded-full mb-4">
                            Complet
                        </span>
                    @endif

                    <a href="{{ route('user.event.show', $event->id) }}" class="block text-center bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                        Voir les détails
                    </a>
                </div>
            </div>
        @endforeach
    </div>


    <div class="mt-6">
        {{ $events->appends(request()->query())->links() }}
    </div>
@else
    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-600">Aucun événement trouvé.</p>
    </div>
@endif

@endsection
