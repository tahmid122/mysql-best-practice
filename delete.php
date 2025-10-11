<?php
include_once("./db_connect.php");
include_once("./header.php");
$response = [
    "status" => "",
    "message" => "",
    "data" => []
];
try {
    if (!isset($_GET["id"]) || $_GET["id"] == "") {
        throw new Exception("Id is required to delete");
    }
    $delete_id = $_GET["id"];

    $stmt = $conn->prepare("DELETE FROM TODO WHERE id=?");
    if (!$stmt) {
        throw new Exception("SQL failed" . $conn->error);
    }
    $stmt->bind_param("s", $delete_id);
    if (!$stmt->execute()) {
        throw new Exception("Delete operation failed" . $stmt->error);
    }
    if ($stmt->affected_rows > 0) {
        $response["status"] = "success";
        $response["message"] = "Todo successfully delete";
        $response["data"] = [];
    } else {
        $response["status"] = "failed";
        $response["message"] = "No todo found with ID " . $delete_id;
    }
} catch (Exception $e) {
    $response["status"] = "error";
    $response["message"] = $e->getMessage();
    $response["data"] = [];
} finally {
    echo json_encode($response);
}
