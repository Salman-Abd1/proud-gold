<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reseller;
use Illuminate\Http\Request;

class ResellerController extends Controller
{
    public function index()
    {
        $resellers = Reseller::paginate(10);
        return view('admin.resellers.index', compact('resellers'));
    }

    public function create()
    {
        return view('admin.resellers.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'location' => 'required', 'phoneNumber' => 'required']);
        Reseller::create($request->all());
        return redirect()->route('admin.resellers.index')->with('success', 'Reseller berhasil ditambahkan.');
    }

    public function edit(Reseller $reseller)
    {
        return view('admin.resellers.edit', compact('reseller'));
    }

    public function update(Request $request, Reseller $reseller)
    {
        $request->validate(['name' => 'required', 'location' => 'required', 'phoneNumber' => 'required']);
        $reseller->update($request->all());
        return redirect()->route('admin.resellers.index')->with('success', 'Reseller berhasil diperbarui.');
    }

    public function destroy(Reseller $reseller)
    {
        $reseller->delete();
        return redirect()->route('admin.resellers.index')->with('success', 'Reseller berhasil dihapus.');
    }
}
