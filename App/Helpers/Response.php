<?php

namespace App\Helpers;

final class Response{
    public static function JsonResponse(int $statusCode, bool $status, $data = null, $erro = null) {
        http_response_code($statusCode);
        header('Content-Type: application/json');

        echo json_encode([
            'status' => $status,
            'data' => $data,
            'erro' => $erro
        ]);
        exit;
    }
}