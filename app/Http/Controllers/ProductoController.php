<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\MultimediaProducto;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ProductoRequest;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

use Yajra\DataTables\DataTables;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $productos = Producto::with('categoria')->select('productos.*');

            return DataTables::of($productos)
                ->addIndexColumn()
                ->addColumn('acciones', function ($producto) {
                    return "
                    <a href='" . route('productos.show', $producto->id) . "' class='btn btn-info btn-sm'>Ver </a>
                    <a href='" . route('productos.edit', $producto->id) . "' class='btn btn-warning btn-sm btn-editar'>Editar </a>
                    <a href='" . route('productos.destroy', $producto->id) . "' class='btn btn-danger btn-sm btn-eliminar'>Eliminar </a>";
                })
                ->editColumn('estado_producto', function ($producto) {
                    return "<button data-status='" . $producto->estado_producto . "'  value='" . route('productos.update', $producto->id) . "'  class=' btn-cambiar-estado btn btn-" . ($producto->estado_producto ==  "ACTIVO" ? 'success' : 'danger') . " '>" . $producto->estado_producto . " </button>";
                })
                ->editColumn('categoria_id', function ($producto) {
                    return $producto->categoria->nombre_categoria;
                })
                ->rawColumns(['acciones', 'estado_producto'])
                ->make(true);
        }


        return view('producto.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $producto = new Producto();

        $categorias  =  Categoria::get();

        $html = view('producto.form', compact('producto', 'categorias'))->render();

        return response()->json(['html' => $html]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        try {

            DB::beginTransaction();


            $producto = Producto::create($request->all());

            $this->guardarMultimedia($request->file('imagenes'), $producto);


            DB::commit();

            return response()->json(['success' => 'Producto Creado Correctamente.'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al crear el producto.'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $producto = Producto::find($id);

        return view('producto.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);

        $categorias  =  Categoria::get();

        $edit = true;
        $html = view('producto.form', compact('producto', 'categorias', 'edit'))->render();

        return response()->json(['html' => $html]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {

        // dd( $request->all());



        if ($request->method() == 'PATCH') {
            $producto->update($request->all());
            return response()->json(['success' => 'Estado actualizado correctamente.']);
        }


        try {

            DB::beginTransaction();
            $producto->update($request->all());

            $this->guardarMultimedia($request->file('imagenes'), $producto);


            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al actualizar el producto.', 'exception' => $e->getMessage()], 500);
        }




        return response()->json(['success' => 'Producto actualizado correctamente.']);
    }

    public function destroy($id)
    {

        $producto = Producto::findOrFail($id);

        $multimedias = $producto->multimediaProductos;

        foreach ($multimedias as $item) {
            Storage::disk('public')->delete($item->url_multimedia);
            $item->delete();
        }

        $producto->delete();


        return response()->json(['success' => 'Producto eliminado correctamente.']);
    }

    private function guardarMultimedia($listadoImagenes, $producto)
    {

        foreach ($listadoImagenes as $index => $imagen) {

            $nombreImagen = time() . '_' . now()->format('d_m_Y_H_i_s') . "." . $imagen->getClientOriginalExtension();

            $imagen->move(storage_path('app/public/productos'), $nombreImagen);

            MultimediaProducto::create([
                'url_multimedia' => "productos/" . $nombreImagen,
                'tipo_multimedia' => 'imagen',
                'producto_id' => $producto->id,
                'es_principal' => $index === 0 ? 1 : 0,
            ]);
        }
    }
}
