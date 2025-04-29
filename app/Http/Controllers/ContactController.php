<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    // Show the contact form
    // Show the contact list
    public function index(Request $request)
    {
        $query = Contact::query();

        // Search functionality: search by 'Nom' or 'email'
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($query) use ($request) {
                $query->where('nom', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Pagination with a default of 10 per page
        $contacts = $query->paginate($request->input('per_page', 10));

        return view('backend.contact.index', compact('contacts'));
    }
    
    // Handle the form submission
    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'Nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'nullable|string|max:15',
            'organization' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'sujet' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Create a new contact entry
        Contact::create([
            'nom' => $request->input('Nom'),
            'email' => $request->input('email'),
            'telephone' => $request->input('telephone'),
            'organization' => $request->input('organization'),
            'address' => $request->input('address'),
            'sujet' => $request->input('sujet'),
            'message' => $request->input('message'),
        ]);

        // Redirect with a success message
        return redirect()->to(env('APP_URL'))->with('success', 'Thank you for subscribing!');
    }
}
