<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. AMBIL DATA PRODUK DARI POSTGRESQL (ODOO)
        // ==========================================
        try {
            $productsFromOdoo = DB::connection('pgsql_odoo')
                ->table('product_product')
                ->join('product_template', 'product_product.product_tmpl_id', '=', 'product_template.id')
                ->select(
                    'product_product.id as product_id', 
                    'product_template.name', 
                    'product_template.list_price as price'
                )
                ->limit(50)
                ->get();
            
            // Perbaiki nama produk yang berupa JSON
            foreach ($productsFromOdoo as $product) {
                if (str_starts_with($product->name, '{"en_US":')) {
                    $json = json_decode($product->name, true);
                    $product->name = $json['en_US'] ?? $product->name;
                }
            }
        } catch (\Exception $e) {
            $productsFromOdoo = [];
            session()->flash('error', 'Koneksi ke PostgreSQL Odoo gagal: ' . $e->getMessage());
        }
        
        // ==========================================
        // 2. AMBIL DATA BACKUP DARI SQL SERVER
        // ==========================================
        try {
            $backupProducts = DB::connection('sqlsrv_backup')
                ->table('backup_products')
                ->orderBy('backup_date', 'desc')
                ->get();
            
            // Perbaiki nama produk yang berupa JSON di backup
            foreach ($backupProducts as $product) {
                if (str_starts_with($product->name, '{"en_US":')) {
                    $json = json_decode($product->name, true);
                    $product->name = $json['en_US'] ?? $product->name;
                }
            }
        } catch (\Exception $e) {
            $backupProducts = [];
            session()->flash('error', 'Koneksi ke SQL Server gagal: ' . $e->getMessage());
        }
        
        // ==========================================
        // 3. AMBIL STATISTIK BACKUP LOGS
        // ==========================================
        try {
            $totalBackupLogs = DB::connection('sqlsrv_backup')
                ->table('backup_logs')
                ->count();
            
            $lastBackup = DB::connection('sqlsrv_backup')
                ->table('backup_logs')
                ->orderBy('backup_date', 'desc')
                ->first();
                
            $successfulBackups = DB::connection('sqlsrv_backup')
                ->table('backup_logs')
                ->where('status', 'SUCCESS')
                ->count();
                
            $failedBackups = DB::connection('sqlsrv_backup')
                ->table('backup_logs')
                ->where('status', 'FAILED')
                ->count();
        } catch (\Exception $e) {
            $totalBackupLogs = 0;
            $lastBackup = null;
            $successfulBackups = 0;
            $failedBackups = 0;
        }
        
        // ==========================================
        // 4. AMBIL DATA RECEIPTS DARI ODOO (PostgreSQL)
        // ==========================================
        try {
            $receipts = DB::connection('pgsql_odoo')
                ->table('stock_picking')
                ->where('picking_type_id', 1) // Receipts
                ->select('name', 'partner_id', 'scheduled_date', 'state', 'origin')
                ->orderBy('scheduled_date', 'desc')
                ->limit(10)
                ->get();
            
            // Format tanggal
            foreach ($receipts as $receipt) {
                if ($receipt->scheduled_date) {
                    $receipt->formatted_date = date('d/m/Y', strtotime($receipt->scheduled_date));
                } else {
                    $receipt->formatted_date = '-';
                }
            }
        } catch (\Exception $e) {
            $receipts = [];
            // Optional: log error
            // \Log::error('Receipts error: ' . $e->getMessage());
        }
        
        // ==========================================
        // 5. KIRIM KE VIEW
        // ==========================================
        return view('dashboard', [
            'productsFromOdoo' => $productsFromOdoo,
            'backupProducts' => $backupProducts,
            'totalBackupLogs' => $totalBackupLogs,
            'lastBackup' => $lastBackup,
            'successfulBackups' => $successfulBackups,
            'failedBackups' => $failedBackups,
            'receipts' => $receipts,
        ]);
    }
}