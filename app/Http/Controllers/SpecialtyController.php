<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use Illuminate\Http\Request;

class SpecialtyController extends Controller
{
    public function index()
    {
        $specialties = Specialty::withCount('doctors')->orderBy('name')->paginate(15);

        return view('specialties.index', compact('specialties'));
    }

    public function store(Request $request)
    {
        Specialty::create($request->validate(['name' => ['required', 'max:100', 'unique:specialties,name']]));

        return back()->with('success', 'Specialty added.');
    }

    public function update(Request $request, Specialty $specialty)
    {
        $specialty->update($request->validate([
            'name' => ['required', 'max:100', 'unique:specialties,name,'.$specialty->specialty_id.',specialty_id'],
        ]));

        return back()->with('success', 'Specialty updated.');
    }

    public function destroy(Specialty $specialty)
    {
        if ($specialty->doctors()->exists()) {
            return back()->with('error', 'Doctors still use this specialty.');
        }
        $specialty->delete();

        return back()->with('success', 'Specialty deleted.');
    }
}
