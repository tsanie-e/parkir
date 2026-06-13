<?php
namespace App\Http\Controllers;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller {

    public function destroy(Location $location)
    {
        // Cek dulu apakah ada transaksi yang pake lokasi ini
        if ($location->transactions()->exists()) {
            return redirect()->route('location.index')
                ->with('error', 'Lokasi tidak bisa dihapus karena masih ada transaksi yang terhubung!');
        }

        // Kalau nggak ada transaksi, baru deh hapus
        $location->delete();

        return redirect()->route('location.index')
            ->with('success', 'Lokasi berhasil dihapus');
    }

    public function index(Request $request) {
        $query = Location::query();
        if ($request->search) {
            $query->where('location_name', 'like', '%'.$request->search.'%');
        }
        $locations = $query->get();
        return view('location.index', compact('locations'));
    }

    public function create() {
        return view('location.create');
    }

    public function store(Request $request) {
        $request->validate([
            'location_name' => 'required|string|max:100',
            'max_motorcycle' => 'required|integer|min:0',
            'max_car' => 'required|integer|min:0',
            'max_other' => 'required|integer|min:0',
        ]);
        Location::create($request->only(['location_name','max_motorcycle','max_car','max_other']));
        return redirect()->route('location.index')->with('success', 'New Location was successfully saved!');
    }

    public function edit(Location $location) {
        return view('location.edit', compact('location'));
    }

    public function update(Request $request, Location $location) {
        $request->validate([
            'location_name' => 'required|string|max:100',
            'max_motorcycle' => 'required|integer|min:0',
            'max_car' => 'required|integer|min:0',
            'max_other' => 'required|integer|min:0',
        ]);
        $location->update($request->only(['location_name','max_motorcycle','max_car','max_other']));
        return redirect()->route('location.index')->with('success', 'Location updated successfully!');
    }
}
