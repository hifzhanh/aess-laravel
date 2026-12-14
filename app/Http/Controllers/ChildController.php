<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChildController extends Controller
{
    public function index()
    {
        return view('children.index');
    }

    public function create()
    {
        return view('children.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('children.index');
    }

    public function edit(string $child)
    {
        return view('children.edit', ['childId' => $child]);
    }

    public function update(Request $request, string $child)
    {
        return redirect()->route('children.index');
    }

    public function destroy(string $child)
    {
        return redirect()->route('children.index');
    }
}