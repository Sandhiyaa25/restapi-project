<?php
class JsonMiddleware {
    public static function handle() {
        header("Content-Type: application/json");
    }
}
