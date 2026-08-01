<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Designation;

class DesignationController extends Controller
{
    public function index()
    {
        $designations = Designation::paginate(10);
        return view('designations.index', compact('designations'));
    }

    public function create()
    {
        $designation = new Designation();
        return view('designations.create', compact('designation'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:designations,title',
        ]);

        Designation::create($request->all());

        return redirect()->route('designations.index')
            ->with('success', 'Designation Created Successfully');
    }

    public function edit(Designation $designation)
    {
        return view('designations.edit', compact('designation'));
    }

    public function update(Request $request, Designation $designation)
    {
        $request->validate([
            'title' => 'required|unique:designations,title,' . $designation->id,
        ]);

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
