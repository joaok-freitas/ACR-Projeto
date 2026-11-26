<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use App\Http\Requests\StoreRentalRequest;
use App\Http\Requests\UpdateRentalRequest;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if( Auth::user()->isAdmin)
            return back();

        $user = Auth::user();
        $rentals = $user->rentals;

        return view('rentals.index', ['rentals' => $rentals]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        if (Auth::user()->isAdmin) {
            return back();
        }
        $car = Car::find($id);
        return view('rentals.create', ['car' => $car]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRentalRequest $request)
    {
        if( Auth::user()->isAdmin)
            return back();

        $start = new \DateTimeImmutable($request->start_date);
        $end = new \DateTimeImmutable($request->end_date);
        $days = $start->diff($end)->days + 1;

        $car = Car::findOrFail($request->car_id);
        $user = Auth::user();

        $rental = new Rental();
        $rental->user_id = $user->id;
        $rental->car_id = $request->car_id;
        $rental->start_date = $request->start_date;
        $rental->end_date = $request->end_date;
        $rental->total_price = $car->price_per_day * $days;
        $rental->save();

        return redirect(route('rentals.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Rental $rental)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rental $rental)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRentalRequest $request, Rental $rental)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rental $rental)
    {
        //
    }
}
