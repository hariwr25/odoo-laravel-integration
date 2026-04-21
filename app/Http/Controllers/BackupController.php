<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function backup(Request $request)
    {
        try {
            // Ambil data dari Odoo (PostgreSQL)
            $products = DB::connection('pgsql_odoo')
                ->table('product_product')
                ->join('product_template', 'product_product.product_tmpl_id', '=', 'product_template.id')
                ->select('product_product.id as product_id', 'product_template.name', 'product_template.list_price as price')
                ->get();
            
            if ($products->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada produk yang di-backup.');
            }
            
            // Simpan ke SQL Server
            foreach ($products as $product) {
                // Parse JSON name jika diperlukan
                $name = $product->name;
                if (str_starts_with($name, '{"en_US":')) {
                    $json = json_decode($name, true);
                    $name = $json['en_US'] ?? $name;
                }
                
                DB::connection('sqlsrv_backup')
                    ->table('backup_products')
                    ->updateOrInsert(
                        ['product_id' => $product->product_id],
                        [
                            'name' => $name,
                            'price' => $product->price,
                            'backup_date' => now()
                        ]
                    );
            }
            
            // Catat ke backup_logs
            DB::connection('sqlsrv_backup')
                ->table('backup_logs')
                ->insert([
                    'backup_date' => now(),
                    'total_products' => $products->count(),
                    'status' => 'SUCCESS',
                    'notes' => 'Backup berhasil dari Odoo ke SQL Server'
                ]);
            
            return redirect()->back()->with('success', 'Backup berhasil! ' . $products->count() . ' produk disimpan.');
            
        } catch (\Exception $e) {
            // Catat error ke backup_logs
            DB::connection('sqlsrv_backup')
                ->table('backup_logs')
                ->insert([
                    'backup_date' => now(),
                    'total_products' => 0,
                    'status' => 'FAILED',
                    'notes' => $e->getMessage()
                ]);
            
            return redirect()->back()->with('error', 'Backup gagal: ' . $e->getMessage());
        }
    }
}