<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resources = Resource::with('user')->orderBy('created_at', 'desc')->get();
        return view('resources.index', compact('resources'));
    }

    /**
     * Show the form for creating a new resource (Teacher/Admin).
     */
    public function create()
    {
        return view('teacher.resources.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['teacher', 'admin'])) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'required|url',
            'type' => 'required|string',
            'difficulty' => 'required|string',
        ]);

        Resource::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'link' => $request->link,
            'type' => $request->type,
            'difficulty' => $request->difficulty,
        ]);

        return redirect()->route('resources.index')->with('status', 'Resource shared successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resource $resource)
    {
        $user = Auth::user();
        if ($user->id !== $resource->user_id && $user->role !== 'admin') {
            abort(403);
        }

        $resource->delete();

        return redirect()->route('resources.index')->with('status', 'Resource deleted.');
    }
}
