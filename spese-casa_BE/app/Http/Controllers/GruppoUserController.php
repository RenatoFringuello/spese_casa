<?php

namespace App\Http\Controllers;

use App\Models\GruppoUser;
use Illuminate\Http\Request;

class GruppoUserController extends Controller
{
    protected $valid_fields = [
        'id_gruppi' => 'required|numeric',
        'id_users' => 'required|numeric',
    ];

    /**
     * Store a newly created resource in storage.
     * 
     * @param string $route - il nome della view (es. articoli, gruppi, spese)
     */
    public function store(Request $request, string $route)
    {
        $users = $request->listUsers;
        foreach ($users as $user_id) {
            $singleRequest = new Request([], [$user_id, $request["gruppo_id"]]);
            // per ogni utente inserito nella lista utenti gruppo faccio una insert in tabella gruppiusers
            $validated = $singleRequest->validate($this->valid_fields);
            GruppoUser::create($validated);
        }

        return redirect()->route($route . '.index')
                         ->with('success', 'Gruppo aggiunto con successo!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $gruppiusers = GruppiUsers::findOrFail($id);
        return view('gruppiusers.show', compact('gruppiusers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gruppiusers = GruppiUsers::findOrFail($id);
        return view('gruppiusers.edit', compact('gruppiusers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->valid_fields);
        
        $gruppiusers = GruppiUsers::findOrFail($id);
        $gruppiusers->update($validated);

        return redirect()->route('gruppiusers.index')
                         ->with('success', 'GruppiUsers aggiornato con successo!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $gruppiusers = GruppiUsers::findOrFail($id);
        $gruppiusers->delete();
        return redirect()->route('gruppiusers.index')
                         ->with('success', 'GruppiUsers eliminato con successo!');;
    }
}