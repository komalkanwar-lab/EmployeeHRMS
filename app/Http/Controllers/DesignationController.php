<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Designation;
use App\Http\Requests\DesignationRequest;

class DesignationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $designations = Designation::when($search, function ($query, $search) {
            $query->where('designation_name', 'like', "%{$search}%");
        })->paginate(10);
        
        $designations->appends(['search' => $search]);

        return view('designations.index', compact('designations', 'search'));
    }

    public function create()
    {
        $designation = new Designation();
        return view('designations.create', compact('designation'));
    }

    public function store(DesignationRequest $request)
    {
        Designation::create($request->all());

        return redirect()->route('designations.index')
            ->with('success', 'Designation Created Successfully');
    }

    public function edit(Designation $designation)
    {
        return view('designations.edit', compact('designation'));
    }

    public function update(DesignationRequest $request, Designation $designation)
    {
        $designation->update($request->all());

        return redirect()->route('designations.index')
            ->with('success', 'Designation Updated Successfully');
    }

    public function destroy(Designation $designation)
    {
        $designation->delete();
        return redirect()->route('designations.index')
            ->with('success', 'Designation Deleted Successfully');
    }
}
