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
     * Show the form for creating a new resource (Admin or Organization).
     */
    public function create()
    {
        if (Auth::user()->role === 'organization') {
            return view('organization.datasets.create');
        }
        return view('admin.datasets.create');
    }

    /**
     * Store a newly created resource in storage (Admin or Organization).
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'dataset_file' => 'required|file|mimes:csv,txt,xlx,xls,pdf,zip,json|max:20480',
        ]);

        $filePath = null;
        if ($request->hasFile('dataset_file')) {
            $file = $request->file('dataset_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('datasets', $fileName, 'public');
        }

        Dataset::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'file_path' => '/storage/' . $filePath,
        ]);

        if (Auth::user()->role === 'organization') {
            return redirect()->route('organization.dashboard')->with('status', 'Dataset uploaded successfully.');
        }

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
     * Download the specified resource.
     */
    public function download(Dataset $dataset)
    {
        // Remove '/storage/' prefix to get relative path for Storage facade
        $relativePath = str_replace('/storage/', '', $dataset->file_path);
        
        if (Storage::disk('public')->exists($relativePath)) {
            return Storage::disk('public')->download($relativePath);
        }
        
        return back()->with('error', 'File not found.');
    }

    /**
     * Remove the specified resource from storage (Admin only).
     */
    public function destroy(Dataset $dataset)
    {
        // Allow Admin OR the Dataset Owner to delete
        if (Auth::user()->role !== 'admin' && Auth::id() !== $dataset->user_id) {
            abort(403);
        }

        // Remove '/storage/' prefix to get relative path
        $relativePath = str_replace('/storage/', '', $dataset->file_path);
        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
        
        $dataset->delete();

        return redirect()->route('datasets.index')->with('status', 'Dataset deleted.');
    }
}
