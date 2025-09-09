<?php
include 'db.php';
header("Content-Type: application/json");
require 'methods.php';
$api = new api();
$uri = explode("/", trim($_SERVER["REQUEST_URI"], "/"));
$method = $_SERVER["REQUEST_METHOD"];


function getRequestData()
{
    $method = $_SERVER['REQUEST_METHOD'];
    $input = file_get_contents("php://input");

    if ($_SERVER["CONTENT_TYPE"] === "application/json") {
        return json_decode($input, true);
    } else {
        parse_str($input, $data);
        return $data;
    }
}


switch ($method) {
    case 'GET':
    if (isset($uri[1]) && $uri[1] === 'user' && isset($uri[2]) && is_numeric($uri[2])) {
        // GET /user/{id}
        $userid = intval($uri[2]);
        echo json_encode($api->getUserBorrowedBooks($userid));
    } else {
        // GET /books
        echo json_encode($api->getbooks());
    }
    break;

    case 'POST':
        $data = getRequestData();
        if (!isset($data['bookid']) || !isset($data['userid'])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing parameters"]);
            exit;
        }
        echo json_encode($api->borrowbook($data['bookid'], $data['userid']));
        break;

    case 'PUT':
        $data = getRequestData();
        
        if (!isset($data['bookid']) || !isset($data['userid'])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing parameters"]);
            exit;
        }
        echo json_encode($api->returnbook($data['bookid'], $data['userid']));
        break;

    case 'DELETE':
        $data = getRequestData();
        if (!isset($data['bookid'])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing parameters"]);
            exit;
        }
        echo json_encode($api->removebook($data['bookid']));
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
        break;
}
