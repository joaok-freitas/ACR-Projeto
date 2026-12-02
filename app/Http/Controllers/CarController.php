<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\Car;
use App\Models\Vclass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CarController extends Controller
{
    public function indexByVclass(Request $request, int|string|null $id = null): View
    {
        $vclasses = Vclass::all();
        $order = match ($request->query('order')) {
            'asc' => 'asc',
            'desc' => 'desc',
            default => null,
        };

        if ($id === null) {
            $carsQuery = Car::query();
            $activeVclassId = null;
        } else {
            $vclass = Vclass::findOrFail($id);
            $carsQuery = $vclass->cars();
            $activeVclassId = $vclass->id;
        }

        if ($order !== null) {
            $carsQuery->orderBy('price_per_day', $order)->orderBy('id');
        }

        $cars = $carsQuery->get();

        return view('cars.index', [
            'cars' => $cars,
            'vclasses' => $vclasses,
            'idVclassAtiva' => $activeVclassId,
            'ordemAtiva' => $order,
        ]);
    }

    public function highlight()
    {
        $car = Car::inRandomOrder()->first();

        return view('welcome', ['car' => $car]);

    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        return $this->indexByVclass($request, null);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (! Auth::user()->isAdmin) {
            return back();
        }
        $vclasses = Vclass::all();

        return view('cars.create', ['vclasses' => $vclasses]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request)
    {
        $car = Car::create([
            'make' => $request->make,
            'model' => $request->model,
            'year' => $request->year,
            'color' => $request->color,
            'image' => $request->image,
            'license_plate' => $request->license_plate,
            'price_per_day' => $request->price_per_day,
            'vclass_id' => $request->vclass,
        ]);

        return redirect(route('cars.show', $car->id));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $car = Car::find($id);

        return view('cars.show', ['car' => $car]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        if (! Auth::user()->isAdmin) {
            return back();
        }
        $car = Car::find($id);
        $vclasses = Vclass::all();

        return view('cars.create', ['vclasses' => $vclasses, 'car' => $car]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, int $id)
    {
        $car = Car::find($id);

        $car->make = $request->make;
        $car->model = $request->model;
        $car->year = $request->year;
        $car->color = $request->color;
        $car->image = $request->image;
        $car->license_plate = $request->license_plate;
        $car->price_per_day = $request->price_per_day;
        $car->vclass_id = $request->vclass;

        $car->save();

        return redirect(route('cars.show', $car->id));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        if (! Auth::user()->isAdmin) {
            return back();
        }

        $car = Car::find($id);
        $car->delete();

        return redirect(route('cars.index'));
    }
}
