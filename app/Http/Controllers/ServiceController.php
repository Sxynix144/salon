<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderByDesc('created_at')->get();
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'duration'     => 'required|string|max:50',
            'description'  => 'nullable|string',
        ]);

        Service::create($request->only('service_name', 'price', 'duration', 'description'));

        return back()->with('success', 'Service added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'duration'     => 'required|string|max:50',
            'description'  => 'nullable|string',
        ]);

        Service::findOrFail($id)->update($request->only('service_name', 'price', 'duration', 'description'));

        return back()->with('success', 'Service updated successfully.');
    }

    public function destroy($id)
    {
        Service::findOrFail($id)->delete();
        return back()->with('success', 'Service deleted successfully.');
    }
}