<?php

header("Content-Type: application/json");

include("./config/db.php");
include("./api/UserController.php");

$request = $_SERVER['REQUEST_URI'];

$request = str_replace("/phpcrud", "", $request);

$request = trim($request, "/");

switch($request){

    case "getUsers":
        UserController::getUsers($conn);
        break;

    case "getUser":
        UserController::getUser($conn);
        break;

    case "addUser":
        UserController::addUser($conn);
        break;

    case "updateUser":
        UserController::updateUser($conn);
        break;

    case "deleteUser":
        UserController::deleteUser($conn);
        break;

    default:
        echo json_encode([
            "status" => false,
            "message" => "Route Not Found"
        ]);
}
?>