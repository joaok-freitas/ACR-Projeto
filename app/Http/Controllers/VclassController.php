<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVclassRequest;
use App\Http\Requests\UpdateVclassRequest;
use App\Models\Vclass;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VclassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $vclasses = Vclass::all();

        return view('vclasses.index', ['vclasses' => $vclasses]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (! Auth::user()->isAdmin) {
            return back();
        }

        return view('vclasses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVclassRequest $request)
    {
        if (! Auth::user()->isAdmin) {
            return back();
        }

        Vclass::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect(route('vclass.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Vclass $vclass)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (! Auth::user()->isAdmin) {
            return back();
        }

        $vclass = Vclass::find($id);

        return view('vclasses.create', ['vclass' => $vclass]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVclassRequest $request, $id)
    {
        if (! Auth::user()->isAdmin) {
            return back();
        }

        $vclass = Vclass::find($id);
        $vclass->name = $request->name;
        $vclass->description = $request->description;
        $vclass->save();

        return redirect(route('vclass.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        if (! Auth::user()->isAdmin) {
            return back();
        }

        $vclass = Vclass::find($id);
        $vclass->delete();

        return redirect(route('vclass.index'));
    }
}
