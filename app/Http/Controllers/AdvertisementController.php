<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    /**
     * Display a listing of the resource for Organizations or Admins.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $ads = Advertisement::with('user')->get();
            return view('admin.ads.index', compact('ads'));
        } elseif ($user->role === 'organization') {
            $ads = Advertisement::where('user_id', $user->id)->get();
            return view('organization.ads.index', compact('ads'));
        } else {
            // For students/teachers to browse approved ads
            $ads = Advertisement::where('status', 'approved')->get();
            return view('ads.index', compact('ads'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('organization.ads.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'link' => 'required|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $request->file('image')->store('ads', 'public');
            // store() returns path like 'ads/filename.ext' — make it web-accessible via Storage::url
            $imagePath = Storage::url($path);
        } else {
            // fallback placeholder
            $imagePath = 'https://via.placeholder.com/150';
        }

        Advertisement::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'link' => $request->link,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        return redirect()->route('organization.ads.index')->with('status', 'Advertisement created successfully. Pending approval.');
    }

    /**
     * Approve or Reject an ad (Admin only).
     */
    public function updateStatus(Request $request, Advertisement $advertisement)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $advertisement->update(['status' => $request->status]);

        return back()->with('status', 'Advertisement status updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Advertisement $advertisement)
    {
        if (Auth::user()->id !== $advertisement->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $advertisement->delete();

        return back()->with('status', 'Advertisement deleted.');
    }
}
