<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ClientController extends Controller
{
    public function index()
    {
        // Fetch clients paginated
        $clients = Client::latest()->paginate(10);

        // Dashboard stats
        $totalClients = Client::count();
        $activeClients = Client::where('status', 1)->count();
        $inactiveClients = Client::where('status', 0)->count();
        $newClients7Days = Client::where('created_at', '>=', Carbon::now()->subDays(7))->count();

        return view('clients.index', compact(
            'clients',
            'totalClients',
            'activeClients',
            'inactiveClients',
            'newClients7Days'
        ));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|string|max:50|unique:clients,client_id',
            'company_name' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = isset($data['status']) ? (bool)$data['status'] : 0;

        Client::create($data);

        return redirect()->route('clients.index')
                         ->with('success', 'Client created successfully');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'client_id' => 'required|string|max:50|unique:clients,client_id,' . $client->id,
            'company_name' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = isset($data['status']) ? (bool)$data['status'] : 0;

        $client->update($data);

        return redirect()->route('clients.index')
                         ->with('success', 'Client updated successfully');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
                         ->with('success', 'Client deleted successfully');
    }

    public function getYardsByClient(Client $client)
    {
        return response()->json($client->yards);
    }
}
