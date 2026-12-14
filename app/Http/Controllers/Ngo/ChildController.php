<?php

namespace App\Http\Controllers\Ngo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChildController extends Controller
{
    public function index()
    {
        return view('ngo.children.index');
    }

    public function show(string $child)
    {
        return view('ngo.children.show', ['childId' => $child]);
    }

    public function update(Request $request, string $child)
    {
        return back();
    }

    public function takeOn(string $child)
    {
        return back();
    }

    public function release(string $child)
    {
        return back();
    }
}