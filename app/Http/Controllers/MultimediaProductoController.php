<?php

namespace App\Http\Controllers;

use App\Models\MultimediaProducto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\MultimediaProductoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MultimediaProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $multimediaProductos = MultimediaProducto::paginate();

        return view('multimedia-producto.index', compact('multimediaProductos'))
            ->with('i', ($request->input('page', 1) - 1) * $multimediaProductos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $multimediaProducto = new MultimediaProducto();

        return view('multimedia-producto.create', compact('multimediaProducto'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MultimediaProductoRequest $request): RedirectResponse
    {
        MultimediaProducto::create($request->validated());

        return Redirect::route('multimedia-productos.index')
            ->with('success', 'MultimediaProducto created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $multimediaProducto = MultimediaProducto::find($id);

        return view('multimedia-producto.show', compact('multimediaProducto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $multimediaProducto = MultimediaProducto::find($id);

        return view('multimedia-producto.edit', compact('multimediaProducto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MultimediaProductoRequest $request, MultimediaProducto $multimediaProducto): RedirectResponse
    {
        $multimediaProducto->update($request->validated());

        return Redirect::route('multimedia-productos.index')
            ->with('success', 'MultimediaProducto updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        MultimediaProducto::find($id)->delete();

        return Redirect::route('multimedia-productos.index')
            ->with('success', 'MultimediaProducto deleted successfully');
    }
}
