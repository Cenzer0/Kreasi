<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Destination;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $tours = Tour::where('is_active', true)
            ->with('destination')
            ->withCount('schedules')
            ->latest()
            ->take(6)
            ->get();

        // Featured destinations for homepage
        $destinations = Destination::where('is_active', true)
            ->where('is_featured', true)
            ->withCount('tours')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        return view('front.index', compact('tours', 'destinations'));
    }

    public function tours(Request $request)
    {
        $query = Tour::where('is_active', true)
            ->with('destination')
            ->withCount('schedules');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('location', 'like', '%' . $request->q . '%')
                  ->orWhereHas('destination', fn ($d) => $d->where('name', 'like', '%' . $request->q . '%'));
            });
        }

        if ($request->filled('destination')) {
            $query->where('destination_id', $request->destination);
        }

        $tours = $query->latest()->paginate(9);

        // Get destinations for filter sidebar
        $allDestinations = Destination::where('is_active', true)
            ->withCount('tours')
            ->orderBy('name')
            ->get();

        return view('front.tours', compact('tours', 'allDestinations'));
    }

    public function detail(Tour $tour)
    {
        abort_if(!$tour->is_active, 404);

        $tour->load(['destination', 'schedules' => function($q) {
            $q->where('is_active', true)
              ->where('available_seat', '>', 0)
              ->orderBy('departure_date', 'asc');
        }, 'itineraries', 'documentations', 'mapsLocations']);

        return view('front.detail', compact('tour'));
    }

    public function destinasi()
    {
        $destinations = Destination::where('is_active', true)
            ->withCount('tours')
            ->orderBy('sort_order')
            ->paginate(12);

        return view('front.destinasi', compact('destinations'));
    }

    public function galeri()
    {
        $galleries = \App\Models\Documentation::whereHas('tour', function($q) {
            $q->where('is_active', true);
        })->latest()->paginate(16);

        return view('front.galeri', compact('galleries'));
    }

    public function tentangKami()
    {
        $setting = \App\Models\AppSetting::first();
        return view('front.tentang_kami', compact('setting'));
    }
}
