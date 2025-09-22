<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Muscle;
use Illuminate\Http\Request;

class MuscleController extends Controller
{
    public function index()
    {
        $muscles = Muscle::all();
        return view('admin.muscles.index', compact('muscles'));
    }

    public function create()
    {
        return view('admin.muscles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:muscles,name',
        ]);

        Muscle::create($request->only('name'));

        return redirect()->route('admin.muscles.index')
                         ->with('success', 'Muscle created successfully.');
    }

    public function edit(Muscle $muscle)
    {
        return view('admin.muscles.edit', compact('muscle'));
    }

    public function update(Request $request, Muscle $muscle)
    {
        $request->validate([
            'name' => 'required|string|unique:muscles,name,' . $muscle->id,
        ]);

        $muscle->update($request->only('name'));

        return redirect()->route('admin.muscles.index')
                         ->with('success', 'Muscle updated successfully.');
    }

    public function destroy(Muscle $muscle)
    {
        $muscle->delete();

        return redirect()->route('admin.muscles.index')
                         ->with('success', 'Muscle deleted successfully.');
    }
}
