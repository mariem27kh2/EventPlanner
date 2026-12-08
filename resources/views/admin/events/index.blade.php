@extends('layouts.admin')

@section('title', 'Liste des Événements')

@section('content')
<div class="p-10">

    <h1 class="text-3xl font-bold text-violet-600 mb-8">
        Liste des événements
    </h1>

    <div class="bg-white rounded-xl shadow p-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                Événements
            </h2>

            <a href="{{ route('events.create') }}"
               class="bg-violet-600 text-white px-4 py-2 rounded-lg hover:bg-violet-700">
                Créer un événement
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-50 text-gray-500 text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">Nom</th>
                        <th class="px-6 py-3 text-left">Date</th>
                        <th class="px-6 py-3 text-left">Prix</th>

                        <th class="px-6 py-3 text-left">Capacité</th>
                        <th class="px-6 py-3 text-left">Lieu</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y text-sm text-gray-700">
                    @foreach($events as $event)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $event->title }}</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($event->date)->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">${{ number_format($event->price, 2) }}</td>

                        <td class="px-6 py-4">{{ $event->max_participants }}</td>
                        <td class="px-6 py-4">{{ $event->location }}</td>
                        <td class="px-6 py-4 text-right">
                            <button onclick="openMenu(event, {{ $event->id }})" class="text-xl font-bold">⋮</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $events->links() }}
        </div>
    </div>
</div>

{{-- Dropdown actions --}}
<div id="dropdown" class="hidden fixed bg-white rounded-lg shadow-lg w-32 z-50">
    <a id="editLink" class="block px-4 py-2 hover:bg-gray-100">Modifier</a>
    <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')
        <button class="w-full text-left px-4 py-2 hover:bg-gray-100">Archiver</button>
    </form>
</div>

<script>
function openMenu(event, id) {
    event.stopPropagation();

    const menu = document.getElementById('dropdown');
    const rect = event.target.getBoundingClientRect();

    menu.style.top = rect.bottom + 'px';
    menu.style.left = (rect.left - 80) + 'px';

    document.getElementById('editLink').href = `/admin/events/${id}/edit`;
    document.getElementById('deleteForm').action = `/admin/events/${id}`;

    menu.classList.remove('hidden');
}

document.addEventListener('click', () => {
    document.getElementById('dropdown').classList.add('hidden');
});
</script>
@endsection
