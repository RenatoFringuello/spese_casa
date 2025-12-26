<?php

namespace App\Http\Controllers;

use App\Models\Gruppo;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class GruppoController extends Controller
{
    protected $valid_fields = [
        'den_gruppo' => 'required|string|max:255',
        'desc_gruppo' => 'nullable|string|max:1000',
        'selected_users' => 'array',
        'selected_users.*' => 'exists:users,id_users'
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gruppi = Gruppo::orderBy('created_at')->paginate(15);
        return view('gruppi.index', ["gruppi"=>$gruppi]);
    }
    
    /**
     * Show the form for creating a new resource.
    */
    public function create()
    {
        return view('gruppi.create', ['users'=>User::orderBy('den_nome')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // sovrascrivo selected_users con la stringa convertita in array
        $request->merge([
            'selected_users' => explode(',', (string) $request->input('selected_users')),
        ]);

        $validated = $request->validate($this->valid_fields);
        $gruppo = Arr::except($validated, ['selected_users']);
        $users = $validated['selected_users'];

        $gruppo = Gruppo::create($gruppo);
        $gruppo->users()->sync($users);

        return redirect()->route('gruppi.index')
                         ->with('success', 'Gruppo aggiunto con successo!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
