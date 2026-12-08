<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Event Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="flex flex-col lg:flex-row bg-white rounded-lg shadow-lg w-full max-w-4xl overflow-hidden">


        <div class="lg:w-1/2 relative flex items-center justify-center p-8">

            <!-- Image de fond -->
            <img src="{{ asset(path: 'storage/events/signin.jpg') }}"
                 alt="Inscription"
                 class="absolute inset-0 w-full h-full object-cover opacity-70">


            <div class="absolute inset-0 bg-purple-600 opacity-40"></div>


            <a href="/login"
   class="relative z-10 bg-white text-purple-600 font-semibold px-6 py-2 rounded-lg hover:bg-gray-100 transition">
   Connexion
</a>
        </div>


        <div class="lg:w-1/2 flex flex-col justify-center p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Créer un compte</h2>


            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif


            <form method="POST" action="/register" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-gray-700 mb-1">Nom complet</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label for="email" class="block text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label for="password" class="block text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-gray-700 mb-1">Confirmer le mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <button type="submit"
                        class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition font-semibold">
                    S'inscrire
                </button>
            </form>

        </div>
    </div>

</body>
</html>
