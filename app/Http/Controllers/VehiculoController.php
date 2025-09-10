<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Exception;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicles = Vehiculo::all();
        return view("vehicles", compact('vehicles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("vehicleregister");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
            $validatedData = $request->validate([
                'vin' => 'required|max:255',
                'marca' => 'required|max:255',
                'modelo' => 'required|max:255',
                'anio' => 'required'
            ]);
            Vehiculo::create([
                'vin' => $validatedData["vin"],
                'marca' => $validatedData["marca"],
                'modelo' => $validatedData["modelo"],
                'anio' => $validatedData["anio"],
                'estado' => "R",
            ]);
            return redirect()->route('vehicle.index')->with('success', 'Información guardada correctamente!');
        } catch (Exception $ex) {
            return response([
                'error' => $ex->getMessage()
            ], 400);
        }
        //return redirect()->route('user.index.route')->with('success', 'Record saved successfully!');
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
        $vehicle = Vehiculo::find($id);
        return view("vehicleedition", compact("vehicle"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validatedData = $request->validate([
                'vin' => 'required|max:255',
                'marca' => 'required|max:255',
                'modelo' => 'required|max:255',
                'anio' => 'required'
            ]);

            $user = Vehiculo::find($id);
            $user->update($validatedData);

            return redirect()->route('vehicle.index')->with('success', 'Información guardada correctamente!');
        } catch (Exception $ex) {
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $vehicle = Vehiculo::find($id);
            $vehicle->delete();
            return redirect()->route('vehicle.index')->with('success', 'Vehículo eliminado exitósamente!');
        }
        catch(Exception $ex)
        {

        }
    }
}
