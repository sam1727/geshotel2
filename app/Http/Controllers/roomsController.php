<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\rooms;
use App\Models\categories;

class roomsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rooms = rooms::with('categorie')->get();
        return view('rooms.listrooms', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = categories::all();
        return view('rooms.roomsregister', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'NUMBER_ROOM' => 'required|max:50',
            'PRIX_PAR_NUIT' => 'required|numeric',
            'ETAT' => 'required|max:50',
            'TYPE_ROOM' => 'required|max:50',
            'ID_CATEGORIE' => 'required|exists:categories,id',
        ]);

        rooms::create($data);

        return redirect()->route('rooms.listrooms')->with('success', 'Chambre créée avec succès');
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
        $room = rooms::findOrFail($id);
        $categories = categories::all();
        return view('rooms.edit', compact('room', 'categories'));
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
        $room = rooms::findOrFail($id);

        $data = $request->validate([
            'NUMBER_ROOM' => 'required|max:50',
            'PRIX_PAR_NUIT' => 'required|numeric',
            'ETAT' => 'required|max:50',
            'TYPE_ROOM' => 'required|max:50',
            'ID_CATEGORIE' => 'required|exists:categories,id',
        ]);

        $room->update($data);

        return redirect()->route('rooms.listrooms')->with('success', 'Chambre modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        rooms::destroy($id);
        return redirect()->route('rooms.listrooms')->with('success', 'Chambre supprimée');
    }
}
