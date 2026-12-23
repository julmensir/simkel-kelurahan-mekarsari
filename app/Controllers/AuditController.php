<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AuditController extends Controller
{
    public function index()
    {
        $logs = db_connect()->table('audit_logs al')
            ->select('al.*, u.name AS user_name, u.email AS user_email')
            ->join('users u', 'u.id = al.user_id', 'left')
            ->orderBy('al.id', 'DESC')->limit(100)->get()->getResultArray();

        return view('audit/index', [
            'title' => 'Audit Log Keamanan',
            'logs'  => $logs,
        ]);
    }
}
