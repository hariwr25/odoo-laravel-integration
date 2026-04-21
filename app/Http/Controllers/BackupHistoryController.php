<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupHistoryController extends Controller
{
    public function index()
    {
        $logs = DB::connection('sqlsrv_backup')
            ->table('backup_logs')
            ->orderBy('backup_date', 'desc')
            ->paginate(20);
        
        return view('backup.history', compact('logs'));
    }
}