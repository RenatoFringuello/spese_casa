<?php

namespace App\Http\Controllers;

use App\Models\Articolo;
use Illuminate\Http\Request;

class ArticoloController extends Controller
{
    protected $valid_fields = [
        'den_articolo' => 'required|string|max:255',
        'den_brand' => 'required|string|max:255',
        'num_capacita' => 'nullable|numeric',
        'cod_unita' => 'nullable|string|max:5',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articoli = Articolo::orderBy('den_articolo')->paginate(15);
        return view('articoli.index', ['articoli'=>$articoli]);
    }
    
    /**
     * Show the form for creating a new resource.
    */
    public function create()
    {
        return view('articoli.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->valid_fields);

        Articolo::create($validated);

        return redirect()->route('articoli.index')
                         ->with('success', 'Articolo aggiunto con successo!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $articolo = Articolo::findOrFail($id);
        return view('articoli.show', compact('articolo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $articolo = Articolo::findOrFail($id);
        return view('articoli.edit', compact('articolo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->valid_fields);
        
        $articolo = Articolo::findOrFail($id);
        $articolo->update($validated);

        return redirect()->route('articoli.index')
                         ->with('success', 'Articolo aggiornato con successo!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $articolo = Articolo::findOrFail($id);
        $articolo->delete();
        return redirect()->route('articoli.index')
                         ->with('success', 'Articolo eliminato con successo!');;
    }
}
