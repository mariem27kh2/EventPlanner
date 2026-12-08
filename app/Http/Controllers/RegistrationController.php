<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{

    public function index()
    {
        $registrations = Registration::with(['user', 'event'])
            ->orderByDesc('registered_at')
            ->paginate(10);

        return view('admin.registrations.index', compact('registrations'));
    }


    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        // Vérifier si l'utilisateur est déjà inscrit
        $alreadyRegistered = Registration::where('user_id', Auth::id())
            ->where('event_id', $eventId)
            ->exists();

        if ($alreadyRegistered) {
            return back()->withErrors([
                'registration' => 'Vous êtes déjà inscrit à cet événement.'
            ]);
        }

        // quota
        $registeredCount = Registration::where('event_id', $eventId)->count();

        if ($registeredCount >= $event->max_participants) {
            return back()->withErrors([
                'quota' => 'Le nombre maximum de participants est atteint.'
            ]);
        }


        Registration::create([
            'user_id' => Auth::id(),
            'event_id' => $eventId,
            'registered_at' => now(),
        ]);

        return back()->with('success', 'Inscription confirmée');
    }


    public function destroy($id)
    {
        $query = Registration::where('id', $id);

        // Si ce n'est pas un admin → seulement sa propre inscription
        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $registration = $query->firstOrFail();
        $registration->delete();

        return back()->with('success', 'Inscription annulée avec succès.');
    }
}
