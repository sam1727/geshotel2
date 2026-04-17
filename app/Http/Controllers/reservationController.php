<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Paiement;
use App\Models\reservation;
use App\Models\rooms;
use Illuminate\Http\Request;

class reservationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reservations = Reservation::with(['client', 'rooms', 'paiement'])->get();
        return view('reservations.list', compact('reservations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $clients = Client::all();
        $paiements = Paiement::all();
        $rooms = rooms::where('ETAT', 'Disponible')->get();

        //$rooms = rooms::all();
        return view('reservations.register', compact('clients', 'paiements', 'rooms'));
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
            'date_Arrive' => 'required|date',
            'date_Depart' => 'required|date|after_or_equal:date_Arrive',
            'id_client' => 'required',
            'id_pay' => 'required',
            'id_room' => 'required',
            'montant_paiement' => 'required|numeric|min:0',
        ]);
          // Vérifier si la chambre est disponible
            $dispo = Reservation::where('id_room', $request->id_room)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('date_Arrive', [$request->date_Arrive, $request->date_Depart])
                        ->orWhereBetween('date_Depart', [$request->date_Arrive, $request->date_Depart])
                        ->orWhere(function ($query) use ($request) {
                            $query->where('date_Arrive', '<=', $request->date_Arrive)
                                    ->where('date_Depart', '>=', $request->date_Depart);
                        });
                })->exists();

            $room = rooms::find($request->id_room);

            if (!$room || $room->ETAT !== 'Disponible') {
                return back()->withErrors(['id_room' => 'La chambre sélectionnée n\'est pas disponible.'])->withInput();
            }


        Reservation::create($request->all());
        return redirect()->route('reservations.list')->with('success', 'Réservation enregistrée');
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
        $reservation = Reservation::findOrFail($id);
        $clients = Client::all();
        $paiements = Paiement::all();
        $rooms = rooms::all();
        return view('reservations.edit', compact('reservation', 'clients', 'paiements', 'rooms'));
    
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
        $reservation = Reservation::findOrFail($id);
        $request->validate([
            'date_Arrive' => 'required|date',
            'date_Depart' => 'required|date|after_or_equal:date_Arrive',
            'id_client' => 'required',
            'id_pay' => 'required',
            'id_room' => 'required',
        ]);

        $reservation->update($request->all());
        return redirect()->route('reservations.list')->with('success', 'Réservation mise à jour');
    
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Reservation::destroy($id);
        return redirect()->route('reservations.list')->with('success', 'Réservation supprimée');
    }
    
}
