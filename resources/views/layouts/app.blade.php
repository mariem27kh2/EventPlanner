<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Event Planner')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    {{-- Navbar --}}
    <nav class=" text-black p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Event Planner</h1>

            @auth
                <div class="flex gap-4 items-center">
                    @if(Auth::user()->role === 'admin')

                        <a href="{{ route('categories.index') }}" class="hover:underline">Catégories</a>
                        <a href="{{ route('events.index') }}" class="hover:underline">Événements</a>
                    @else
                        <a href="{{ route('user.events') }}" class="hover:underline">Événements</a>
                        <a href="{{ route('user.registrations') }}" class="hover:underline">Mes Inscriptions</a>
                    @endif

                    <span>{{ Auth::user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="bg-purple-500 px-3 py-1 rounded hover:bg-red-600">
                            Déconnexion
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>


    <div class="container mx-auto mt-4">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
    </div>


    <main class="container mx-auto p-8">
        @yield('content')
    </main>

</body>
</html>
