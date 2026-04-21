<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Ambil keyword search
        $search = $request->get('search');
        
        // Query dasar
        $query = DB::connection('pgsql_odoo')
            ->table('product_product')
            ->join('product_template', 'product_product.product_tmpl_id', '=', 'product_template.id')
            ->select(
                'product_product.id as product_id',
                'product_template.name',
                'product_template.list_price as price',
                'product_template.default_code as sku',
                'product_product.create_date'
            );
        
        // Jika ada search, filter (cari di dalam JSON)
        if ($search) {
            $query->where(function($q) use ($search) {
                // Mencari di dalam JSON name (format: {"en_US": "Nama Produk"})
                $q->whereRaw("product_template.name::json->>'en_US' ILIKE ?", ['%' . $search . '%'])
                  ->orWhere('product_template.default_code', 'ilike', '%' . $search . '%')
                  ->orWhere('product_product.id', 'like', '%' . $search . '%');
            });
        }
        
        // Urutkan dan paginate
        $products = $query->orderBy('product_template.name')
            ->paginate(15)
            ->appends(['search' => $search]);
        
        // Parse JSON name untuk ditampilkan
        foreach ($products as $product) {
            if (str_starts_with($product->name, '{"en_US":')) {
                $json = json_decode($product->name, true);
                $product->name = $json['en_US'] ?? $product->name;
            }
        }
        
        return view('products.index', compact('products', 'search'));
    }
    
    public function show($id)
    {
        $product = DB::connection('pgsql_odoo')
            ->table('product_product')
            ->join('product_template', 'product_product.product_tmpl_id', '=', 'product_template.id')
            ->select(
                'product_product.id as product_id',
                'product_template.name',
                'product_template.list_price as price',
                'product_template.default_code as sku',
                'product_product.create_date',
                'product_product.write_date'
            )
            ->where('product_product.id', $id)
            ->first();
        
        if (!$product) {
            abort(404, 'Product not found');
        }
        
        // Parse JSON name
        if (str_starts_with($product->name, '{"en_US":')) {
            $json = json_decode($product->name, true);
            $product->name = $json['en_US'] ?? $product->name;
        }
        
        return view('products.show', compact('product'));
    }
}