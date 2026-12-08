<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="flex flex-col lg:flex-row bg-white rounded-lg shadow-lg w-full max-w-4xl overflow-hidden">


        <div class="lg:w-1/2 relative flex items-center justify-center p-8 hidden lg:flex">
            <img src="{{ asset(path: 'storage/events/conximg.jpg') }}"
                 alt="Illustration Login"
                 class="absolute inset-0 w-full h-full object-cover opacity-70">
            <div class="absolute inset-0 bg-purple-600 opacity-40"></div>

            <a href="/register"
               class="relative z-10 bg-white text-purple-600 font-semibold px-6 py-2 rounded-lg hover:bg-gray-100 transition">
                S'inscrire
            </a>
        </div>

        <!-- Colonne droite : formulaire -->
        <div class="lg:w-1/2 flex flex-col justify-center p-8 w-full">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Connexion</h2>


            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif


            <form method="POST" action="/login" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label for="password" class="block text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <div class="text-right mt-1">
                        <a href="#" class="text-purple-600 text-sm hover:underline">Mot de passe oublié ?</a>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition font-semibold">
                    Connexion
                </button>
            </form>


        </div>
    </div>

</body>
</html>
