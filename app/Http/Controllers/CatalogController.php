<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $equipments = Equipment::orderBy('category')->orderBy('name')->get();
        $coaches = Coach::orderByDesc('rating')->get();

        return view('catalog.index', compact('equipments', 'coaches'));
    }

    public function storeEquipment(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:Raket,Bola,Aksesori'],
            'rental_price' => ['required', 'integer', 'min:5000'],
            'stock' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Equipment::create(array_merge($validated, ['is_active' => true]));

        return back()->with('success', 'Perlengkapan ' . $validated['name'] . ' berhasil ditambahkan.');
    }

    public function destroyEquipment(int $id): RedirectResponse
    {
        $this->ensureAdmin();
        $eq = Equipment::findOrFail($id);
        $eq->delete();

        return back()->with('success', 'Perlengkapan berhasil dihapus.');
    }

    public function storeCoach(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'certification' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:120'],
            'hourly_fee' => ['required', 'integer', 'min:50000'],
            'bio' => ['nullable', 'string', 'max:300'],
        ]);

        Coach::create(array_merge($validated, ['rating' => 4.9, 'is_available' => true]));

        return back()->with('success', 'Pelatih ' . $validated['name'] . ' berhasil ditambahkan.');
    }

    public function destroyCoach(int $id): RedirectResponse
    {
        $this->ensureAdmin();
        $coach = Coach::findOrFail($id);
        $coach->delete();

        return back()->with('success', 'Data pelatih berhasil dihapus.');
    }

    private function ensureAdmin(): void
    {
        if (! Auth::check() || ! Auth::user()->isAdmin()) {
            abort(403, 'Hanya admin klub yang dapat mengubah katalog.');
        }
    }
}
