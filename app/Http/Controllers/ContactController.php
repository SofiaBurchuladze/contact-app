<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Contact;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();

        // Filtering by search input
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%$search%")
                ->orWhere('surname', 'like', "%$search%")
                ->orWhere('phone_number', 'like', "%$search%");
        }

        // Filtering by dropdown selection
        if ($request->filled('filter_field') && $request->filled('filter_value')) {
            $query->where($request->filter_field, $request->filter_value);
        }

        $contacts = $query->orderBy('name')->get();

        // Get unique values for dropdowns
        $names = Contact::select('name')->distinct()->orderBy('name')->pluck('name');
        $surnames = Contact::select('surname')->distinct()->orderBy('surname')->pluck('surname');
        $phones = Contact::select('phone_number')->distinct()->orderBy('phone_number')->pluck('phone_number');

        return view('contacts.index', compact('contacts', 'names', 'surnames', 'phones'));
    }

}
