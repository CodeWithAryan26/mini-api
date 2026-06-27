<?php

// Registered Email: aryan748003@gmail.com

header("Content-Type: application/json");

try {

    $studyTips = [
        "Create a daily study schedule.",
        "Take short breaks after every 45 minutes.",
        "Practice coding or numerical problems regularly.",
        "Revise important topics every week.",
        "Sleep at least 7-8 hours before exams."
    ];

    $response = [
        "status" => "success",
        "total_tips" => count($studyTips),
        "tips" => $studyTips
    ];

    echo json_encode($response, JSON_PRETTY_PRINT);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

?>