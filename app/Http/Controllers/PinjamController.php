<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku_m;
use App\Models\Anggota;
use App\Models\Pinjam_m;

class PinjamController extends Controller
{
    public function index(Pinjam_m $pinjam, Buku_m $buku, Anggota $anggota)
    {
        $data = [
            'query' => $pinjam->paginate(5),
            'optanggota' => $anggota->opt_anggota(),
            'optbuku' => $buku->opt_buku()
        ];
        return view('pinjam.list', $data);
    }

    public function add(Buku_m $buku, Anggota $anggota)
    {
        $data = [
            'optanggota' => $anggota->opt_anggota(),
            'optbuku' => $buku->opt_buku()
        ];
        return view('pinjam.add', $data);
    }

    public function save(Pinjam_m $pinjam, Request $request)
    {
        $validated = $request->validate([
            'ID_Anggota' => 'required',
            'ID_Buku' => 'required',
            'tgl_pinjam' => 'required',
            'tgl_kembali' => 'required',
        ]);

        $data = [
            'ID_Anggota' => $request->input('ID_Anggota'),
            'ID_Buku' => $request->input('ID_Buku'),
            'tgl_pinjam' => $request->input('tgl_pinjam'),
            'tgl_kembali' => $request->input('tgl_kembali'),
        ];

        if ($pinjam->insert_record($data)) {
            return redirect('pinjam')->with('success', 'Data berhasil disimpan');
        }

        return back()->withErrors(['msg' => 'Error saving data.']);
    }
}
