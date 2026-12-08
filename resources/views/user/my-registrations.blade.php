<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Inscriptions - Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white font-sans">


<header class="flex justify-between items-center px-10 py-6 bg-white shadow">
    <h1 class="text-2xl font-bold flex items-center gap-2">
        <span class="text-black">Event</span>
        <span class="text-purple-600">Planner</span>
    </h1>

    <div class="flex items-center gap-4">
        <a href="{{ route('user.events') }}" class="text-purple-600 font-semibold hover:underline">
            ← Événements
        </a>
        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="w-10 h-10 rounded-full" alt="avatar">
        <div class="text-sm">
            <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
            <p class="text-gray-500">{{ Auth::user()->email }}</p>
        </div>
    </div>
</header>


<section class=" text-black py-16">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-2">Mes Inscriptions</h2>

</section>


@if(session('success'))
    <div class="max-w-4xl mx-auto mt-6 bg-green-100 text-green-700 px-4 py-3 rounded text-center font-semibold">
        {{ session('success') }}
    </div>
@endif


<section class="max-w-7xl mx-auto px-10 py-16 grid grid-cols-1 md:grid-cols-2 gap-10">
    @if($registrations->count() > 0)
        @foreach($registrations as $registration)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300">


                @if($registration->event->image)
                    <img src="{{ asset('storage/' . $registration->event->image) }}" alt="{{ $registration->event->title }}" class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 bg-gray-300 flex items-center justify-center">
                        <span class="text-gray-500">Aucune image</span>
                    </div>
                @endif


                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="bg-purple-100 text-purple-700 text-xs font-semibold px-2 py-1 rounded">
                            {{ $registration->event->category->name }}
                        </span>
                        <span class="text-gray-500 text-sm">
                            Inscrit le {{ \Carbon\Carbon::parse($registration->registered_at)->format('d/m/Y') }}
                        </span>
                    </div>

                    <h3 class="text-2xl font-bold mb-3">{{ $registration->event->title }}</h3>
                    <p class="text-gray-600 mb-3">{{ Str::limit($registration->event->description, 150) }}</p>

                    <p class="text-gray-500 text-sm mb-2">
                        <strong>Date:</strong> {{ \Carbon\Carbon::parse($registration->event->date)->format('d/m/Y à H:i') }}
                    </p>
                    <p class="text-gray-500 text-sm mb-4">
                        <strong>Lieu:</strong> {{ $registration->event->location }}
                    </p>


                    <div class="flex gap-3">
                        <a href="{{ route('user.event.show', $registration->event->id) }}" class="flex-1 bg-purple-600 text-white py-3 rounded-lg text-center font-semibold hover:bg-purple-700 transition">
                            Voir les détails
                        </a>

                        <form method="POST" action="{{ route('user.registration.cancel', $registration->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette inscription ?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                                Annuler
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-span-full bg-purple-50 text-purple-800 p-8 rounded-xl text-center">
            <p class="mb-4">Vous n'êtes inscrit à aucun événement pour le moment.</p>
            <a href="{{ route('user.events') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                Découvrir les événements disponibles
            </a>
        </div>
    @endif
</section>

</body>
</html>
