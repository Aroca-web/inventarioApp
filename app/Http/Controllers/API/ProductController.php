<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    /**
     * Obtiene y devuelve todos los productos con su historial asociado.
     */
    public function index()
    {
        $products = Product::with('histories')->get();
        return response()->json($products);
    }

    /**
     * Valida y almacena un nuevo producto en la base de datos.
     * También crea el primer registro de historial si tiene un usuario asignado.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'ticket' => '',
            'user_name' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'serial' => 'required',
            'status' => 'nullable',
            'type' => 'nullable',
            'localidad' => 'nullable',
            'f_compra' => 'nullable',
            'proveedor' => 'nullable',
        ]);

        $product = Product::create($request->all());

        if ($product->user_name) {
            $product->histories()->create([
                'user_name' => $product->user_name,
                'description' => $product->description,
                'ticket' => $product->ticket,
                'applied_by' => auth()->user() ? auth()->user()->name : 'Sistema'
            ]);
        }

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);
    }

    /**
     * Muestra la información de un producto específico, incluyendo su historial.
     */
    public function show(Product $product)
    {
        $product->load('histories');
        return response()->json($product);
    }

    /**
     * Actualiza la información de un producto existente.
     * Si cambia el usuario asignado, cierra el historial anterior y crea uno nuevo.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'user_name' => 'required',
            'brand' => 'nullable',
            'model' => 'nullable',
            'serial' => 'nullable',
            'status' => 'nullable',
            'type' => 'nullable',
            'localidad' => 'nullable',
            'f_compra' => 'nullable',
            'proveedor' => 'nullable',
            'description' => 'nullable',
            'ticket' => 'nullable',
        ]);

        $oldUserName = $product->user_name;

        $data = $request->all();
        // Asegurar que no enviamos nulos a columnas que no los permiten
        $data['status'] = $data['status'] ?? ($product->status ?? 'ASIGNADO');
        $data['type'] = $data['type'] ?? ($product->type ?? 'OTRO');

        // Actualizar el producto con los datos saneados
        $product->update($data);

        // Si el usuario ha cambiado, gestionar el historial
        if (strtoupper($oldUserName) !== strtoupper($product->user_name)) {
            // Cerrar el último historial abierto
            $lastHistory = $product->histories()->whereNull('returned_at')->latest('assigned_at')->first();
            if ($lastHistory) {
                $lastHistory->update(['returned_at' => now()]);
            }

            // Crear nuevo registro de historial
            $product->histories()->create([
                'user_name' => $product->user_name,
                'description' => $product->description ?? 'Cambio de usuario vía edición',
                'ticket' => $product->ticket,
                'applied_by' => auth()->user() ? auth()->user()->name : 'Sistema'
            ]);
        }

        return response()->json([
            'message' => 'Producto actualizado correctamente',
            'product' => $product->load('histories')
        ]);
    }

    /**
     * Elimina un producto de la base de datos.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }

    /**
     * Actualiza la localidad de varios productos al mismo tiempo (acciones en lote).
     */
    public function batchUpdateLocality(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'localidad' => 'required|string'
        ]);

        Product::whereIn('id', $request->ids)->update(['localidad' => $request->localidad]);

        return response()->json(['message' => 'Localidades actualizadas correctamente']);
    }

    /**
     * Procesa la importación masiva de productos (ej. desde un archivo CSV) 
     * y crea sus respectivos historiales de asignación.
     */
    public function bulkStore(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.name' => 'required',
            'products.*.user_name' => 'required',
            'products.*.brand' => 'required',
            'products.*.model' => 'required',
            'products.*.serial' => 'required',
        ]);

        $importedIds = [];
        $errors = [];

        foreach ($request->products as $index => $productData) {
            try {
                $product = Product::create($productData);
                $importedIds[] = $product->id;

                if ($product->user_name) {
                    $product->histories()->create([
                        'user_name' => $product->user_name,
                        'description' => $product->description ?? 'Importado vía CSV',
                        'ticket' => $product->ticket ?? null,
                        'applied_by' => auth()->user() ? auth()->user()->name : 'Sistema'
                    ]);
                }
            } catch (\Exception $e) {
                $errors[] = [
                    'index' => $index,
                    'name' => $productData['name'] ?? 'Desconocido',
                    'error' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'message' => 'Proceso de importación finalizado',
            'imported_count' => count($importedIds),
            'imported_ids' => $importedIds,
            'errors' => $errors
        ], 207);
    }
}