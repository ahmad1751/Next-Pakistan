<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DatasetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datasets = Dataset::with('user')->orderBy('created_at', 'desc')->get();
        return view('datasets.index', compact('datasets'));
    }

    /**
     * Display a listing of the resource for Admin.
     */
    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        $datasets = Dataset::with('user')->latest()->get();
        return view('admin.datasets.index', compact('datasets'));
    }

    /**
     * Show the form for creating a new resource (Admin only).
     */
    public function create()
    {
        return view('admin.datasets.create');
    }

    /**
     * Store a newly created resource in storage (Admin only).
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            // 'file' => 'required|file', // Mocking file upload for now
        ]);

        // Mock file path
        $filePath = '/storage/datasets/mock-data.csv';

        Dataset::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'file_path' => $filePath,
        ]);

        return redirect()->route('datasets.index')->with('status', 'Dataset uploaded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dataset $dataset)
    {
        return view('datasets.show', compact('dataset'));
    }

    /**
     * Remove the specified resource from storage (Admin only).
     */
    public function destroy(Dataset $dataset)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // Storage::delete($dataset->file_path); // Mock
        $dataset->delete();

        return redirect()->route('datasets.index')->with('status', 'Dataset deleted.');
    }
}
