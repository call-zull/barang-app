<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;

class BarangController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index(Request $request)
    {
        $q = $request->query('q');
        $barangs = Barang::when($q, function ($query) use ($q) {
                $query->where(function($sub) use ($q) {
                    $sub->where('kode_barang', 'like', "%{$q}%")
                        ->orWhere('nama_barang', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(3)
            ->withQueryString();

        return view('barang.index', compact('barangs', 'q'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(StoreBarangRequest $request)
    {
        Barang::create($request->validated());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(UpdateBarangRequest $request, Barang $barang)
    {
        $barang->update($request->validated());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}