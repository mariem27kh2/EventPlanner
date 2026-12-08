<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function events(Request $request)
    {
        $query = Event::with('category');


        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }


        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        $events = $query->orderBy('date', 'desc')->paginate(9);
        $categories = Category::all();

        return view('user.events', compact('events', 'categories'));
    }

   public function show($id)
{
    $event = Event::with('category')->findOrFail($id);

    $isRegistered = Registration::where('event_id', $id)
        ->where('user_id', Auth::id())
        ->exists();


    $otherEvents = Event::where('id', '!=', $id)
        ->latest()
        ->take(3)
        ->get();


    return view('user.event-detail', compact('event', 'isRegistered', 'otherEvents'));
}


    public function register(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $alreadyRegistered = Registration::where('event_id', $id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyRegistered) {
            return redirect()->back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }


        $registeredCount = Registration::where('event_id', $id)->count();
        if ($registeredCount >= $event->max_participants) {
            return redirect()->back()->with('error', 'Cet événement est complet.');
        }

        Registration::create([
            'event_id' => $id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Inscription réussie !');
    }

    public function myRegistrations()
    {
        $registrations = Registration::with('event.category')
            ->where('user_id', Auth::id())
            ->orderBy('registered_at', 'desc')
            ->get();

        return view('user.my-registrations', compact('registrations'));
    }

    public function cancelRegistration($id)
    {
        $registration = Registration::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $registration->delete();

        return redirect()->back()->with('success', 'Inscription annulée avec succès.');
    }
}
