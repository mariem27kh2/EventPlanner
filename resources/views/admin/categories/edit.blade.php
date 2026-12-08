@extends('layouts.admin')

@section('title', 'Modifier la Catégorie')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-50 p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-8">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Modifier la Catégorie</h1>

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')


            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-medium mb-2">Nom de la catégorie</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                       placeholder="Entrez le nom de la catégorie" required>
                @error('name')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>



            <div class="flex gap-4">
                <a href="{{ route('categories.index') }}"
                   class="flex-1 text-center px-4 py-2 border border-purple-600 text-purple-600 rounded-lg hover:bg-purple-50">
                    Annuler
                </a>
                <button type="submit"
                        class="flex-1 bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                    Mettre à Jour
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
