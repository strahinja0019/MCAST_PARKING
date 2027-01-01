<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Driver;

class DriverController extends Controller
{
    function index()
    {
        $drivers = Driver::orderBy('name')->get();
        return view('drivers.index', compact('drivers'));
    }

    function create()
    {
        $driver = new Driver();
        return view('drivers.create', compact('driver'));
    }

    function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'phone' => 'required|digits:8',
            'plate_number' => 'required|max:10|unique:drivers',
        ]);

        Driver::create($request->all());
        return redirect()->route('drivers.index')->with('message', 'Driver added!');
    }

    function edit($id)
    {
        $driver = Driver::find($id);
        return view('drivers.edit', compact('driver'));
    }

    function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'phone' => 'required|digits:8',
            'plate_number' => ['required', 'max:10', Rule::unique('drivers')->ignore($id)],
        ]);

        $driver = Driver::find($id);
        $driver->update($request->all());
        return redirect()->route('drivers.index')->with('message', 'Changes saved!');
    }

    function destroy($id)
    {
        $driver = Driver::find($id);
        $driver->delete();
        return redirect()->route('drivers.index')->with('message', 'Driver deleted!');
    }
}