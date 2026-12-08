@extends('layouts.admin')

@section('title', 'Modifier l\'Événement')

@section('content')
<div class="min-h-screen bg-gray-100">

    <div class="max-w-4xl mx-auto mt-10 px-6">
        <h2 class="text-3xl font-bold text-center text-black mb-8">Modifier l'Événement</h2>


        <div class="bg-white rounded-xl shadow p-8 space-y-6">


            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded mb-6">
                    <strong>Erreurs de validation :</strong>
                    <ul class="list-disc ml-5 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')


                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="title">Titre *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}" placeholder="Titre"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600" required>
                    @error('title')
                        <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                    @enderror
                </div>


                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="category_id">Catégorie *</label>
                    <select name="category_id" id="category_id" required
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                    @enderror
                </div>


                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="date">Date & Heure *</label>
                    <input type="datetime-local" name="date" id="date"
                        value="{{ old('date', \Carbon\Carbon::parse($event->date)->format('Y-m-d\TH:i')) }}"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600" required>
                    @error('date')
                        <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                    @enderror
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2" for="price">Prix *</label>
                        <input type="number" name="price" id="price" value="{{ old('price', $event->price) }}" placeholder="Prix"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600" required>
                        @error('price')
                            <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2" for="max_participants">Capacité *</label>
                        <input type="number" name="max_participants" id="max_participants"
                            value="{{ old('max_participants', $event->max_participants) }}" placeholder="Capacité" min="1"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600" required>
                        @error('max_participants')
                            <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="location">Lieu *</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}" placeholder="Lieu"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600" required>
                    @error('location')
                        <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                    @enderror
                </div>


                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="pricing">Tarification *</label>
                    <select name="pricing" id="pricing" required
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600">
                        <option value="">Sélectionner la tarification</option>
                        <option value="FREE ACCESS" {{ old('pricing', $event->pricing) == 'FREE ACCESS' ? 'selected' : '' }}>GRATUIT</option>
                        <option value="PAID" {{ old('pricing', $event->pricing) == 'PAID' ? 'selected' : '' }}>PAYANT</option>
                    </select>
                    @error('pricing')
                        <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                    @enderror
                </div>


                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="image">Image de l'événement</label>
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full p-6 border border-gray-300 rounded-lg bg-gray-100 text-gray-700">
                    @if($event->image)
                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="mt-2 max-w-xs rounded-lg">
                    @endif
                    @error('image')
                        <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                    @enderror
                </div>


                <div>
                    <label class="block text-gray-700 font-medium mb-2" for="description">Description *</label>
                    <textarea name="description" id="description" rows="5"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600"
                        required>{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                    @enderror
                </div>


                <div class="flex gap-4 mt-4">
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-3 rounded-lg">
                        Mettre à jour
                    </button>
                    <a href="{{ route('events.index') }}" class="w-full bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 rounded-lg text-center">
                        Annuler
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
