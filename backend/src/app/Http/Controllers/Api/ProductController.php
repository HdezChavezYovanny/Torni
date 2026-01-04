<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);

        //si existe búsqueda
        if ($request->filled('search'))
        {
            $query->where('name', 'ilike', '%' . $request->search . '%');
        }

        //ordenamiento
        $sortBy = $request->get('sort_by', 'id');
        $sortDir=$request->get('sort_dir', 'asc');

        if(!in_array($sortBy, ['id', 'name', 'price', 'stock'])){
            $sortBy='id';
        }
        if(!in_array($sortDir, ['asc', 'desc'])){
            $sortDir='asc';
        }

        //paginación
        $perPage=(int) $request->get('per_page', 20);

        if ($perPage<=0){
            $perPage=$query->count();
        }

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

    public function show(Product $product)
    {
        return $product;
    }

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());
        return response()->json($product, 201);
    }

    public function update(UpdateProductRequest $request, int $id)
    {
        $product=Product::find($id);

        if(!$product)
        {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $product->update($request->validated());
        return response()->json($product);
    }

    public function destroy(int $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ]);
    }

}
