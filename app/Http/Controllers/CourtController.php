<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourtController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type', '');
        $today = Carbon::today()->format('Y-m-d');
        $totalSlots = Court::CLOSE_HOUR - Court::OPEN_HOUR;

        $query = Court::query();
        if ($type !== '') {
            $query->where('court_type', $type);
        }

        $courts = $query->orderBy('code')->get();
        $availability = [];
        foreach ($courts as $court) {
            $booked = $court->bookedHoursForDate($today);
            $availability[$court->id] = [
                'free' => max(0, $totalSlots - count($booked)),
                'total' => $totalSlots,
            ];
        }

        return view('courts.index', compact('courts', 'type', 'availability', 'today'));
    }

    public function create(): View
    {
        $this->ensureAdmin();
        return view('courts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:courts,code'],
            'name' => ['required', 'string', 'max:120'],
            'court_type' => ['required', 'in:Indoor Panoramic,Indoor Classic,Outdoor Roofed,Championship'],
            'surface' => ['required', 'string', 'max:80'],
            'base_price' => ['required', 'integer', 'min:50000'],
            'peak_surcharge' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,maintenance'],
            'facilities' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:600'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        Court::create($validated);

        return redirect()->route('courts.index')
            ->with('success', 'Lapangan ' . $validated['name'] . ' berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $this->ensureAdmin();
        $court = Court::findOrFail($id);
        return view('courts.edit', compact('court'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->ensureAdmin();
        $court = Court::findOrFail($id);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:courts,code,' . $court->id],
            'name' => ['required', 'string', 'max:120'],
            'court_type' => ['required', 'in:Indoor Panoramic,Indoor Classic,Outdoor Roofed,Championship'],
            'surface' => ['required', 'string', 'max:80'],
            'base_price' => ['required', 'integer', 'min:50000'],
            'peak_surcharge' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,maintenance'],
            'facilities' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:600'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $court->update($validated);

        return redirect()->route('courts.index')
            ->with('success', 'Lapangan ' . $court->name . ' berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->ensureAdmin();
        $court = Court::findOrFail($id);
        $name = $court->name;
        $court->delete();

        return redirect()->route('courts.index')
            ->with('success', 'Lapangan ' . $name . ' berhasil dihapus.');
    }

    private function ensureAdmin(): void
    {
        if (! Auth::check() || ! Auth::user()->isAdmin()) {
            abort(403, 'Hanya admin klub yang dapat mengelola data lapangan.');
        }
    }
}
