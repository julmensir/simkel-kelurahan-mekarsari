<?php

if (! function_exists('mask_nik')) {
    function mask_nik(?string $nik): string
    {
        if (! $nik || strlen($nik) < 8) {
            return (string) $nik;
        }
        return substr($nik, 0, 4) . str_repeat('*', max(0, strlen($nik) - 8)) . substr($nik, -4);
    }
}

if (! function_exists('simkel_audit')) {
    /**
     * Catat aktivitas sensitif ke tabel audit_logs (tanpa NIK utuh / password).
     */
    function simkel_audit(string $aksi, string $tabel, ?int $recordId = null, ?string $ringkasan = null, ?int $userId = null): void
    {
        try {
            $db = db_connect();
            $req = service('request');
            $db->table('audit_logs')->insert([
                'user_id'    => $userId ?? session()->get('user_id'),
                'aksi'       => $aksi,
                'tabel'      => $tabel,
                'record_id'  => $recordId,
                'ringkasan'  => $ringkasan ? mb_substr($ringkasan, 0, 255) : null,
                'ip_address' => $req ? $req->getIPAddress() : null,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menulis audit_logs: ' . $e->getMessage());
        }
    }
}

if (! function_exists('rupiah')) {
    function rupiah($nominal): string
    {
        return 'Rp ' . number_format((float) $nominal, 0, ',', '.');
    }
}
