<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index()
    {
        $exercises = Exercise::latest()->paginate(10);
        return view('admin.exercises.index', compact('exercises'));
    }

    public function create()
    {
        return view('admin.exercises.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'muscles'     => 'nullable|array',
            'muscles.*'   => 'exists:muscles,id',
            'equipment'   => 'nullable|string',
        ]);

        $exercise = Exercise::create($request->only(['name','description','equipment']));

        if ($request->has('muscles')) {
            $exercise->muscles()->sync($request->muscles);
        }

        return redirect()->route('admin.exercises.index')
            ->with('success', 'Exercise created successfully.');
    }

    public function edit(Exercise $exercise)
    {
        return view('admin.exercises.edit', compact('exercise'));
    }

    public function update(Request $request, Exercise $exercise)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'muscles'     => 'nullable|array',
            'muscles.*'   => 'exists:muscles,id',
            'equipment'   => 'nullable|string',
        ]);

        $exercise->update($request->only(['name','description','equipment']));
        $exercise->muscles()->sync($request->muscles ?? []);

        return redirect()->route('admin.exercises.index')
            ->with('success', 'Exercise updated successfully.');
    }

    public function destroy(Exercise $exercise)
    {
        $exercise->delete();
        return redirect()->route('admin.exercises.index')
            ->with('success', 'Exercise deleted successfully.');
    }
}
