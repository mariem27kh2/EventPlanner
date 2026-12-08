<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Event Planner')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

{{-- navadmin --}}
<nav class="bg-transparent px-10 py-6 flex justify-between items-center">

    <h1 class="text-2xl font-bold">
        <span class="text-black">Event</span>
        <span class="text-violet-600">Planner</span>
    </h1>


    <div class="flex items-center gap-10">


        <div class="flex gap-6 text-gray-700 font-medium">
            <a href="{{ route('categories.index') }}" class="hover:text-violet-600">
                Catégories
            </a>

            <a href="{{ route('events.index') }}" class="hover:text-violet-600">
                Événements
            </a>

            <a href="{{ route('admin.registrations.index') }}" class="hover:text-violet-600">
                Inscriptions
            </a>
        </div>


        <div class="flex items-center gap-4">
            <div class="text-right text-sm">
                <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                <p class="text-gray-500">{{ Auth::user()->email }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="bg-violet-600 text-white px-4 py-2 rounded-lg hover:bg-violet-700">
                    Déconnexion
                </button>
            </form>
        </div>

    </div>
</nav>


<main>
    @yield('content')
</main>

</body>
</html>
