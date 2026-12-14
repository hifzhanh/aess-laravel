<?php

use App\Http\Resources\ChildResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// GET /api/my/children with header "Authorization: Bearer <token>": the logged-in parent's own children only.
Route::middleware('auth:sanctum')->get('/my/children', function (Request $request) {
    return ChildResource::collection($request->user()->children()->with('screeningResults')->get());
});
