<?php

// Registered Email: aryan748003@gmail.com

header("Content-Type: application/json");

try {

    if (!isset($_GET['name']) || trim($_GET['name']) == "") {
        throw new Exception("Name is required.");
    }

    $name = htmlspecialchars(trim($_GET['name']));

    $response = [
        "status" => "success",
        "message" => "Hello, $name! Welcome to the Mini API Project."
    ];

    echo json_encode($response);

} catch (Exception $e) {

    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

?>