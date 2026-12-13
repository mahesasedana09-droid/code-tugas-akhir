<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Kelola cabang dan kontak (KF-14). Admin hanya dapat mengubah data
 * cabangnya sendiri; data cabang lain hanya ditampilkan.
 */
class OutletController extends Controller
{
    public function index(Request $request): View
    {
        $outlets = Outlet::with('priceRegion')->orderBy('price_region_id')->orderBy('id')->get();
        $editing = $outlets->firstWhere('id', $request->user()->outlet_id);

        return view('admin.outlets', compact('outlets', 'editing'));
    }

    public function update(Request $request, Outlet $outlet): RedirectResponse
    {
        abort_unless($outlet->id === $request->user()->outlet_id, 403, 'Anda hanya dapat mengubah data cabang Anda sendiri.');

        $outlet->update($this->validated($request));

        return redirect()->route('admin.outlet.index')->with('success', 'Data cabang berhasil diperbarui');
    }

    private function validated(Request $request): array
    {
        $request->merge(['whatsapp' => $this->normalizePhone($request->input('whatsapp'))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'whatsapp' => ['required', 'regex:/^62\d{8,13}$/'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp harus diawali 62 dan berisi 10–15 digit.',
        ], [
            'name' => 'nama cabang',
            'address' => 'alamat',
            'whatsapp' => 'nomor WhatsApp',
            'maps_url' => 'tautan Google Maps',
            'opening_hours' => 'jam operasional',
        ]);
    }

    /** Ubah 0812..., +62 812... menjadi 62812... */
    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }
}
