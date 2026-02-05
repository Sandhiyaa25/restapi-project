<?php
require "config/database.php";
require "middlewares/JsonMiddleware.php";
require "helpers/Response.php";
require "models/Patient.php";
require "controllers/PatientController.php";

JsonMiddleware::handle();

$db = Database::connect();
$controller = new PatientController($db);

$request = explode("/", $_GET['request'] ?? "");
$method = $_SERVER['REQUEST_METHOD'];

if ($request[0] === "patients") {
    if ($method === "GET" && empty($request[1])) {
        $controller->index();
    } elseif ($method === "GET") {
        $controller->show($request[1]);
    } elseif ($method === "POST") {
        $controller->store();
    } elseif ($method === "PUT") {
        $controller->update($request[1]);
    } elseif ($method === "DELETE") {
        $controller->destroy($request[1]);
    }
}

Response::json(404, ["status" => false, "message" => "Endpoint not found"]);
