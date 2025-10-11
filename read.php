<?php
include_once("./db_connect.php");
include_once("./header.php");

$response = [
    "status" => "",
    "message" => "",
    "data" => []
];

try {
    if ($_SERVER["REQUEST_METHOD"] != "GET") {
        throw new Exception("Only get request allowed");
    }
    $stmt = $conn->prepare("SELECT * FROM todo");
    if (!$stmt) {
        throw new Exception("DB SQL failed" . $conn->error);
    }
    if (!$stmt->execute()) {
        throw new Exception("DB fetch failed" . $stmt->error);
    }
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response["data"][] = $row;
        }
        $response["status"] = "success";
        $response["message"] = "Todos fetch successfully";
    } else {
        $response["status"] = "success";
        $response["message"] = "No todo found";
        $response["data"] = [];
    }
} catch (Exception $e) {
    $response["status"] = "error";
    $response["message"] = $e->getMessage();
} finally {
    echo json_encode($response);
}
