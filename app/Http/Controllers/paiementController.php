<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Illuminate\Http\Request;
use App\Models\Client;

class paiementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$paiements = Paiement::all();
        $paiements = Paiement::with('client')->get();
        return view('paiements.list', compact('paiements'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $clients = Client::all(); 
        return view('paiements.register', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_client' => 'required|exists:clients,id',
            'mode_paiement' => 'required',
            'date_paiement' => 'required|date',
            'montant_paiement' => 'required|numeric',
        ]);

        Paiement::create([
            'id_client' => $request->id_client,
            'mode_paiement' => $request->mode_paiement,
            'date_paiement' => $request->date_paiement,
            'montant_paiement' => $request->montant_paiement,
        ]);
        //Paiement::create($request->all());
        return redirect()->route('paiements.list')->with('success', 'Paiement enregistré');
    }
    

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $paiement = Paiement::findOrFail($id);
        return view('paiements.edit', compact('paiement'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $paiement = Paiement::findOrFail($id);
        $request->validate([
            'mode_paiement' => 'required',
            'date_paiement' => 'required|date',
            'montant_paiement' => 'required|numeric',
        ]);

        $paiement->update($request->all());
        return redirect()->route('paiements.list')->with('success', 'Paiement mis à jour');
    
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Paiement::destroy($id);
        return redirect()->route('paiements.list')->with('success', 'Paiement supprimé');
    }
    
}
