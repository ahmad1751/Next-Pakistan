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

        // Organization Dashboard View
        if (request()->routeIs('organization.ads.index') && $user->role === 'organization') {
            $ads = Advertisement::where('user_id', $user->id)->latest()->get();
            return view('organization.ads.index', compact('ads'));
        }

        // Teacher Dashboard View
        if (request()->routeIs('teacher.ads.index') && $user->role === 'teacher') {
            $ads = Advertisement::where('user_id', $user->id)->latest()->get();
            return view('teacher.ads.index', compact('ads'));
        }

        // Admin Dashboard View
        if (request()->routeIs('admin.ads.index') && $user->role === 'admin') {
            $ads = Advertisement::with('user')->latest()->get();
            return view('admin.ads.index', compact('ads'));
        }

        // Public Board View (Everyone can see approved ads)
        $ads = Advertisement::where('status', 'approved')->latest()->get();
        return view('ads.index', compact('ads'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Advertisement $advertisement)
    {
        // Ensure approved status for non-owners/admins
        if ($advertisement->status !== 'approved') {
             $user = Auth::user();
             if (!$user || ($user->id !== $advertisement->user_id && $user->role !== 'admin')) {
                 abort(404);
             }
        }
        
        return view('ads.show', compact('advertisement'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->role === 'teacher') {
            return view('teacher.ads.create');
        }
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

        $advertisement = Advertisement::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'link' => $request->link,
            'image_path' => $imagePath,
            'status' => 'pending', // Default to pending
        ]);

        // Send notification to all users except the creator
        $users = \App\Models\User::where('id', '!=', Auth::id())->get();
        \Illuminate\Support\Facades\Notification::send($users, new \App\Notifications\NewAdvertisementNotification($advertisement));

        if (Auth::user()->role === 'teacher') {
            return redirect()->route('teacher.ads.index')->with('status', 'Advertisement created successfully. Pending approval.');
        }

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
