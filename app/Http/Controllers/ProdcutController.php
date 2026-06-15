<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdcutStoreRequest;
use App\Models\Prodcut;
use Illuminate\Http\Request;

class ProdcutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $prodcuts = Prodcut::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->paginate(5)
            ->withQueryString();

        return view('prodcuts.index', compact('prodcuts', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('prodcuts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProdcutStoreRequest $request)
    {
        $prodcut = Prodcut::query()->create($request->validated());
        return redirect()->route('prodcuts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prodcut $prodcut)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prodcut $prodcut)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prodcut $prodcut)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prodcut $prodcut)
    {
        //
    }
}
