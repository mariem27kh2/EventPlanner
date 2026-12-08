<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white font-sans">

{{-- HEADER --}}
<header class="flex justify-between items-center px-10 py-6">
    <h1 class="text-2xl font-bold flex items-center gap-4">
        <span class="text-black">Event</span>
        <span class="text-purple-600">Planner</span>
    </h1>

    <div class="flex items-center gap-4">
        <!-- Lien Back -->
        <a href="{{ route('user.events') }}" class="text-purple-600 font-semibold hover:underline">
            ← Back
        </a>

        <!-- Avatar et infos utilisateur -->
        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="w-10 h-10 rounded-full" alt="avatar">
        <div class="text-sm">
            <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
            <p class="text-gray-500">{{ Auth::user()->email }}</p>
        </div>
    </div>
</header>

{{-- HERO SECTION --}}
<section class="relative w-full h-[500px]">
    <img src="{{ asset('storage/' . $event->image) }}" class="w-full h-full object-cover">

    {{-- overlay --}}
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>

    {{-- contenu --}}
    <div class="absolute inset-0 flex items-center">
        <div class="px-10 max-w-2xl text-white">
            <h2 class="text-5xl font-bold mb-4">{{ $event->title }}</h2>
            <p class="text-xl mb-2">{{ $event->location }}</p>
            <p class="text-gray-200 mb-2">
                <strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y, H:i') }}
            </p>
            <p class="text-gray-200 mb-6">
                <strong>Prix:</strong> {{ number_format($event->price, 2) }} €
            </p>
            <p class="text-gray-200 mb-6">
                {{ Str::limit($event->description, 150) }}
            </p>
        </div>
    </div>
</section>


<section class="max-w-7xl mx-auto px-10 py-16 grid grid-cols-1 md:grid-cols-3 gap-12">


    <div>
        <h3 class="text-xl font-bold mb-4">Description</h3>
        <p class="text-gray-600 leading-relaxed">
            {{ $event->description }}
        </p>
    </div>





    <div>
        <h3 class="text-xl font-bold mb-4">Capacity</h3>
        <p class="text-gray-600">
            Seats number :
            <span class="text-purple-600 font-semibold">
                {{ $event->max_participants }} persons
            </span>
        </p>
    </div>
</section>

<section id="book" class="max-w-3xl mx-auto px-10 pb-16">

    @if($isRegistered)
        <div class="bg-green-100 text-green-700 p-4 rounded text-center font-semibold">
            {{ session('success', 'Vous êtes déjà inscrit à cet événement.') }}
        </div>

    @elseif($event->available_spots <= 0)
        <div class="bg-red-100 text-red-700 p-4 rounded text-center font-semibold">
            Cet événement est complet.
        </div>
        <button type="button" disabled class="w-full bg-gray-400 text-white py-4 rounded text-lg font-bold cursor-not-allowed opacity-60">
            S'inscrire à cet événement
        </button>

    @else
        <form method="POST" action="{{ route('user.event.register', $event->id) }}">
            @csrf
            <button class="w-full bg-purple-600 text-white py-4 rounded text-lg font-bold hover:bg-purple-700">
                S'inscrire à cet événement
            </button>
        </form>
    @endif
</section>


<section class="max-w-7xl mx-auto px-10 pb-20">
    <h3 class="text-2xl font-bold mb-8">Other events you may like</h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($otherEvents ?? [] as $other)
            <a href="{{ route('user.event.show', $other->id) }}" class="block bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">


                <div class="relative">
                    <img src="{{ asset('storage/' . $other->image) }}" class="w-full h-48 object-cover">
                    <span class="absolute top-3 left-3 bg-white text-purple-600 text-xs px-3 py-1 rounded">
                        {{ number_format($other->price, 2) }} €
                    </span>
                </div>


                <div class="p-5">
                    <h4 class="font-semibold text-gray-800 mb-2">
                        {{ $other->title }}
                    </h4>
                    <p class="text-sm text-gray-500 mb-1">
                        {{ \Carbon\Carbon::parse($other->date)->translatedFormat('d F Y, H:i') }}
                    </p>
                    <p class="text-sm text-gray-500">
                        {{ $other->location }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>

</body>
</html>
