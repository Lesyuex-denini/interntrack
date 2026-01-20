<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Intern;

class InternController extends Controller
{
    public function index()
    {
        $interns = Intern::all();
        return view('interns.index', compact('interns'));
    }

    public function create()
    {
        return view('interns.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:interns',
            'school' => 'required'
        ]);

        Intern::create ($request->only(['name', 'email', 'school']));
        return redirect()->route('interns.index');
    }

    public function edit(Intern $intern)
    {
        return view('interns.edit', compact('intern'));
    }

    public function update(Request $request, Intern $intern)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:interns,email,' . $intern->id,
            'school' => 'required'
        ]);

        $intern->update($request->only(['name', 'email', 'school']));
        return redirect()->route('interns.index');
    }
}
