<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimoniController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        // Hanya pelanggan yang boleh menulis testimoni
        abort_unless($user && $user->isCustomer() && $user->pelanggan, 403);

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'isi'    => 'required|string|min:10|max:300',
        ], [
            'rating.required' => 'Pilih jumlah bintang terlebih dahulu.',
            'isi.required'    => 'Testimoni tidak boleh kosong.',
            'isi.min'         => 'Testimoni minimal 10 karakter.',
            'isi.max'         => 'Testimoni maksimal 300 karakter.',
        ]);

        $sudahAda = Testimoni::where('id_pelanggan', $user->pelanggan->id_pelanggan)->exists();

        // Satu pelanggan satu testimoni: kalau sudah pernah menulis, isinya diperbarui
        Testimoni::updateOrCreate(
            ['id_pelanggan' => $user->pelanggan->id_pelanggan],
            [
                'nama_tampil' => $user->name,
                'rating'      => $data['rating'],
                'isi'         => $data['isi'],
                'tampil'      => true,
            ]
        );

        return redirect(route('home') . '#testimoni')
            ->with('success', $sudahAda ? 'Testimoni Anda berhasil diperbarui.' : 'Terima kasih! Testimoni Anda sudah tampil.');
    }
}
