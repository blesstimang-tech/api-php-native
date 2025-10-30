<?php
namespace Src\Controllers;

use Src\Helpers\Response;

class VersionController {
    public function show() {
        $data = [
            "api_version" => "1.0.0",
            "app_name" => "API PHP Native",
            "build" => "2025-10-07"
        ];

        // Panggil Response::json dengan data dan kode (bukan array doang)
        Response::json($data, 200);
    }
}