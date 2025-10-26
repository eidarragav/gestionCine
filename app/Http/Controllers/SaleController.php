<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Movie;
use App\Models\Room;
use Carbon\Carbon;

class SaleController extends Controller
{
    public function index()
    {
       $sales = Sale::all();
       $rooms = Room::all();
       $movies = Movie::all();

       return view('sales.index', compact('sales', 'rooms', 'movies'));

    }

    public function store(Request $request)
    {
       $sale = new Sale;
       $sale->tickets = $request->tickets;
       $sale->date = Carbon::now();
       $sale->room_id = $request->room_id;
       $sale->movie_id = $request->movie_id;

       $sale->save();

       return redirect()->route('sales.index');
    }

    public function edit($id)
    {
        $sale = Sale::find($id);
        $movies = Movie::all();
        $rooms = Room::all();
        return view('sales.edit', ['sale' => $sale, 'movies' => $movies, 'rooms' => $rooms]);
    }

    public function update(Request $request, $id)
    {
       $sale = Sale::find($id);

       $sale->tickets = $request->tickets;
       $sale->date = Carbon::now();
       $sale->room_id = $request->room_id;
       $sale->movie_id = $request->movie_id;

       $sale->save();

       return redirect()->route("sales.index");
    }

    public function destroy($id)
    {
        $sale = Sale::find($id);
        $sale->delete();
        return redirect()->route('sales.index');
    }
}
