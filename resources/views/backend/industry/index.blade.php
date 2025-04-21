<?php

namespace App\Http\Controllers;

use App\Models\Industry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class IndustryController extends Controller
{
    public function index()
    {
        $industries = Industry::all();
        return view('backend.industry.index', compact('industries'));
    }

    public function create()
    {
        return view('backend.industry.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:industry,name',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Industry::create($request->only('name'));

        return redirect()->route('industry.index')->with('success', 'Industry created successfully!');
    }

    public function edit($id)
    {
        $industry = Industry::findOrFail($id);
        return view('backend.industry.edit', compact('industry'));
    }

    public function update(Request $request, $id)
    {
        $industry = Industry::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:industry,name,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $industry->update($request->only('name'));

        return redirect()->route('industry.index')->with('success', 'Industry updated successfully!');
    }

    public function destroy($id)
    {
        $industry = Industry::findOrFail($id);
        $industry->delete();

        return redirect()->route('industry.index')->with('success', 'Industry deleted successfully!');
    }
}
