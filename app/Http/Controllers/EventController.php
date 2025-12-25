<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Event;


/**
 * EventController
 *
 * Manages upcoming events: listing, details, creation, and submission.
 */
class EventController extends Controller
{


    /**
     * Display a list of upcoming events.
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $events = Event::orderBy('date', 'asc')->get();
        return view('events', compact('events'));
    }

    /**
     * Show details of a selected event.
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function details($id)
    {
        $event = Event::find($id);
        return view('details', compact('event'));
    }

    /**
     * Display the form to add a new event.
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Handle form submission and display submitted data.
     * Validates that all fields are filled.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function store(Request $request)
    {
        $data = $request->only(['name', 'date', 'location', 'description']);

        // Validate all fields are filled
        foreach (['name', 'date', 'location', 'description'] as $field) {
            if (empty($data[$field])) {
                return view('response', ['error' => 'Please fill all fields']);
            }
        }

        // Store event in database
        $event = Event::create([
            'name' => $data['name'],
            'date' => $data['date'],
            'location' => $data['location'],
            'description' => $data['description'],
            'status' => 'Upcoming',
        ]);

        return view('response', ['event' => $event]);
    }
}
