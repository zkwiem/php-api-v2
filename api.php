<?php
// Set headers for JSON response and CORS
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS requests
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Dummy database
$users = [
    1 => ["id" => 1, "name" => "Alice Smith", "email" => "alice@example.com"],
    2 => ["id" => 2, "name" => "Bob Jones", "email" => "bob@example.com"]
];

// Parse URL path (e.g., /api.php/users/1)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathSegments = explode('/', trim($path, '/'));

// Get resource and ID from URI
// Adjust array indices based on your local folder structure
$resource = end($pathSegments);
$id = is_numeric($resource) ? (int)$resource : null;
if ($id) {
    $resource = $pathSegments[count($pathSegments) - 2];
}

// Route handling
if ($resource !== 'users') {
    http_response_code(404);
    echo json_encode(["status" => 404, "error" => "Endpoint not found"]);
    exit();
}

switch ($method) {
    case 'GET':
        if ($id) {
            if (isset($users[$id])) {
                http_response_code(200);
                echo json_encode(["status" => 200, "data" => $users[$id]]);
            } else {
                http_response_code(404);
                echo json_encode(["status" => 404, "error" => "User not found"]);
            }
        } else {
            http_response_code(200);
            echo json_encode(["status" => 200, "data" => array_values($users)]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['name']) || !isset($data['email'])) {
            http_response_code(400);
            echo json_encode(["status" => 400, "error" => "Missing required fields: name, email"]);
            break;
        }

        $newUser = [
            "id" => count($users) + 1,
            "name" => $data['name'],
            "email" => $data['email']
        ];

        http_response_code(201);
        echo json_encode(["status" => 201, "message" => "User created successfully", "data" => $newUser]);
        break;

    case 'PUT':
        if (!$id || !isset($users[$id])) {
            http_response_code(404);
            echo json_encode(["status" => 404, "error" => "User not found"]);
            break;
        }

        $data = json_decode(file_get_contents("php://input"), true);
        $updatedUser = array_merge($users[$id], $data);

        http_response_code(200);
        echo json_encode(["status" => 200, "message" => "User updated", "data" => $updatedUser]);
        break;

    case 'DELETE':
        if (!$id || !isset($users[$id])) {
            http_response_code(404);
            echo json_encode(["status" => 404, "error" => "User not found"]);
            break;
        }

        http_response_code(200);
        echo json_encode(["status" => 200, "message" => "User $id deleted successfully"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["status" => 405, "error" => "Method not allowed"]);
        break;
}