<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Segment;
use App\Models\Ville;

class SearchController extends Controller
{
    public function index()
    {
        $villes = Ville::orderBy('nom_ville')->get();
        return view('search.form', compact('villes'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'departure' => 'required|different:arrival',
            'arrival' => 'required',
            'date' => 'required|date|after_or_equal:today',
            'voyageurs' => 'required|integer|min:1|max:10'
        ]);

        $segments = Segment::with(['programme', 'bus'])
            ->whereHas('etapes', function ($q) use ($request) {
                $q->where('id_ville', $request->departure);
            })
            ->whereHas('etapes', function ($q) use ($request) {
                $q->where('id_ville', $request->arrival);
            })
            ->get();

        return view('search.results', compact('segments'));
    }
}

