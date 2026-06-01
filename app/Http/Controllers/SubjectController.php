<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::withCount('sessions')->get();
        return view('subjects.index', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'difficulty' => 'required|in:easy,medium,hard',
            'color'      => 'required|string|size:7',
        ]);

        Subject::create($request->only('name', 'difficulty', 'color'));

        return redirect()->back()->with('success', 'Subject added!');
    }

    public function destroy($id)
    {
        Subject::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Subject deleted.');
    }
}
