<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;

class StateController extends Controller
{
    public function listStates()
    {
        $states = State::all();
        return view('list.states', compact('states'));
    }

    public function singleState(State $state)
    {
        return view('list.state', compact('state'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'capital' => 'required|string|max:255',
        ]);

        $state = new State();
        $state->name = $request->input('name');
        $state->capital = $request->input('capital');
        $state->save();

        return redirect()->back()->with('success', 'State created successfully.');
    }

    public function update(Request $request, State $state)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'capital' => 'required|string|max:255',
        ]);

        $state->name = $request->input('name');
        $state->capital = $request->input('capital');
        $state->save();

        return redirect()->back()->with('success', 'State updated successfully.');
    }

    public function delete(State $state)
    {
        $state->delete();
        return redirect()->route('admin.states')->with('success', 'State deleted successfully.');
    }

    public function show(State $state)
    {
        return view('admin.states.show', compact('state'));
    }

    public function create()
    {
        return view('admin.create_state');
    }

    public function edit(State $state)
    {
        return view('admin.edit_state', compact('state'));
    }
}
