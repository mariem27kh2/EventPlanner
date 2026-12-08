@extends('layouts.admin')

@section('title', 'Gestion des Catégories')

@section('content')
<div class="p-10">

    <h1 class="text-3xl font-bold text-purple-600 mb-6">Liste des categories</h1>

    <div class="flex justify-end mb-4">
        <a href="{{ route('categories.create') }}"
           class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
            Creer categorie
        </a>
    </div>

    @if($categories->count() > 0)
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 text-gray-500 text-sm uppercase">
                <tr>
                    <th class="px-6 py-3">Categorie</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($categories as $category)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $category->name }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('categories.edit', $category) }}"
                           class="text-sm text-purple-600 hover:underline mr-3">Modifier</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $categories->links() }}
    </div>

    @else
    <div class="bg-white rounded-xl shadow p-6 text-center text-gray-500">
        No categories found. Start by creating your first category.
    </div>
    @endif

</div>
@endsection
