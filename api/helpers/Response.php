<?php
class Response {
    public static function json($statusCode, $response) {
        http_response_code($statusCode);
        echo json_encode($response);
        exit;
    }
}
