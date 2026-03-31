<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount('courriers')->orderBy('intitule')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'intitule'     => 'required|string|max:200',
            'localisation' => 'nullable|string|max:100',
            'chef_service' => 'nullable|string|max:150',
            'type_service' => 'required|in:DRH,Sous_direction,Service_rattache',
        ]);

        Service::create($request->only('intitule','localisation','chef_service','type_service'));

        return redirect()->route('admin.services.index')
                         ->with('success', 'Service créé avec succès.');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'intitule'     => 'required|string|max:200',
            'localisation' => 'nullable|string|max:100',
            'chef_service' => 'nullable|string|max:150',
            'type_service' => 'required|in:DRH,Sous_direction,Service_rattache',
        ]);

        $service->update($request->only('intitule','localisation','chef_service','type_service'));

        return redirect()->route('admin.services.index')
                         ->with('success', 'Service mis à jour.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        if ($service->courriers()->count() > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer : des courriers sont liés à ce service.');
        }
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service supprimé.');
    }
}