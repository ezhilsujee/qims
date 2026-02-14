<?php

namespace App\Http\Controllers;

use App\Models\Yard;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class YardController extends Controller
{
    // List all yards
    public function index()
    {
        $yards = Yard::with('client')->latest()->get();
        return view('yards.index', compact('yards'));
    }

    // Show create form
    public function create()
    {
        $clients = Client::all();
        return view('yards.create', compact('clients'));
    }

    // Store yard
    public function store(Request $request)
    {
        $request->validate([
            'yard_name' => 'required|string|max:255|unique:yards,yard_name',
            'client_id' => 'required|exists:clients,id',
            'address' => 'nullable|string',
        ]);

        Yard::create([
            'yard_name' => $request->yard_name,
            'client_id' => $request->client_id,
            'address' => $request->description,
        ]);

        return redirect()->route('yards.index')->with('success', 'Yard created successfully.');
    }

    // Show edit form
    public function edit(Yard $yard)
    {
        $clients = Client::all();
        return view('yards.edit', compact('yard', 'clients'));
    }

    // Update yard
    public function update(Request $request, Yard $yard)
    {
        $request->validate([
            'yard_name' => 'required|string|max:255|unique:yards,yard_name,' . $yard->id,
            'client_id' => 'required|exists:clients,id',
            'address' => 'nullable|string',
        ]);

        $yard->update([
            'yard_name' => $request->yard_name,
            'client_id' => $request->client_id,
            'address' => $request->description,
        ]);

        return redirect()->route('yards.index')->with('success', 'Yard updated successfully.');
    }

    // Delete yard
    public function destroy(Yard $yard)
    {
        $yard->delete();
        return redirect()->route('yards.index')->with('success', 'Yard deleted successfully.');
    }
}
