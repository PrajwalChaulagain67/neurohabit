<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HabitController extends Controller
{
    public function index()
    {
        $habits = Habit::where('user_id', Auth::id())->latest()->get();
        return view('habits.index', compact('habits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'frequency' => 'required',
            'priority' => 'required',
            'difficulty' => 'required',
        ]);

        Habit::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'frequency' => $request->frequency,
            'priority' => $request->priority,
            'difficulty' => $request->difficulty,
        ]);

        return redirect()->back()->with('success', 'Habit added successfully');
    }

    public function show($id)
    {
        $habit = Habit::findOrFail($id);
        return view('habitDetails', compact('habit'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required',
            'category' => 'required',
            'frequency' => 'required',
            'priority' => 'required',
            'difficulty' => 'required',
        ]);

        $habit = Habit::findOrFail($id);
        $habit->update($data);
        return back()->with('success', 'Habit updated successfully');;
    }

    public function destroy(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            abort(403);
        }

        $habit->delete();
        return redirect()->back()->with('success', 'Habit deleted successfully');
    }
}
