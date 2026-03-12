<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display all contacts.
     */
    public function index()
    {
        $contacts = Contact::all(); // Get all contacts
        return view('contacts.index', compact('contacts')); // Send to view
    }

    /**
     * Show the form to create a new contact.
     */
    public function create()
    {
        return view('contacts.create'); // Blade file for the form
    }

    /**
     * Save a new contact to the database.
     */
    public function store(Request $request)
    {
        // Validate the form
        $request->validate([
            'name' => 'required',
            'password' => 'required',
        ]);

        // Save to database
        Contact::create([
            'name' => $request->name,
            'password' => $request->password,
        ]);

        // Redirect back to form with a success message
        return redirect('/contact')->with('success', 'Contact added successfully!');
    }
    public function edit(Contact $contact)
{
    return view('contacts.edit', compact('contact'));
}

public function update(Request $request, Contact $contact)
{
    // Validate input
    $request->validate([
        'name' => 'required',
        'password' => 'required',
    ]);

    // Update the contact
    $contact->update([
        'name' => $request->name,
        'password' => $request->password,
    ]);

    return redirect('/contacts')->with('success', 'Contact updated successfully!');
}

public function destroy(Contact $contact)
{
    $contact->delete(); // Remove the contact

    return redirect('/contacts')->with('success', 'Contact deleted successfully!');
}
}

