<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::paginate(1);

        return view('welcome', compact('barang'));
    }

    public function store(Request $request)
    {
        Barang::create($request->all());
        return redirect()->back()->with('success', 'Product created successfully');
    }

    public function update(Request $request)
    {
        $barang = Barang::findOrFail($request->id);
        $barang->update($request->all());

        return redirect()->back()->with('success', 'Product created successfully');
    }

    public function delete(Request $request)
    {
        $barang = Barang::findOrFail($request->id);
        $barang->delete();

        return redirect()->back()->with('success', 'Product created successfully');
    }
}
