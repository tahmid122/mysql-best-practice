
<?php
include_once("./db_connect.php");
include_once("./header.php");
$response = [
    "status" => "",
    "message" => "",
    "data" => []
];
try {
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        throw new Exception("Invalid Request method. Must be POST request");
    }

    $todo_data = json_decode(file_get_contents("php://input"), true);

    if (!isset($todo_data["title"]) || trim($todo_data["title"]) == "") {
        throw new Exception("Title is required");
    };

    $todo_title = $todo_data["title"];

    $stmt = $conn->prepare("INSERT INTO todo (title) VALUES (?)");

    if (!$stmt) {
        throw new Exception("SQL prepare failed" . $conn->error);
    }

    $stmt->bind_param("s", $todo_title);

    if (!$stmt->execute()) {
        throw new Exception("Database insert failed" . $stmt->error);
    }
    $response["status"] = "success";
    $response["message"] = "Todo inserted successfully";
    $response["data"] = ["title" => $todo_title];
} catch (Exception $e) {
    $response["status"] = "error";
    $response["message"] = $e->getMessage();
} finally {
    echo json_encode($response);
}


?>
