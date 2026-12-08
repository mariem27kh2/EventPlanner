@extends('layouts.admin')

@section('content')




<div class="max-w-7xl mx-auto px-6 mt-8">
    <h1 class="text-3xl font-bold text-violet-600">
        List of registrations
    </h1>
</div>


<div class="max-w-7xl mx-auto px-6 mt-6">
    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-semibold mb-4">Registrations</h2>

        <table class="w-full text-left">
            <thead>
                <tr class="border-b text-gray-500 text-sm">
                    <th class="py-3">Event title</th>

                    <th class="py-3">User’s email</th>
                </tr>
            </thead>

            <tbody>
                @forelse($registrations as $registration)
                    <tr class="border-b last:border-none">
                        <td class="py-4">
                            {{ $registration->event->title }}
                        </td>



                        <td class="py-4 text-gray-600">
                            {{ $registration->user->email }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-6 text-center text-gray-500">
                            No registrations found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
