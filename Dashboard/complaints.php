<?php
include('database.php');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        // Fetch specific complaint details
        $id = intval($_GET['id']);
        $stmt = $connection->prepare("SELECT * FROM complaints WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        echo json_encode($result->fetch_assoc());
    } else {
        // Fetch all complaints
        $query = "SELECT id, full_name, class_name,details, category, evidence, created_at, status FROM complaints ORDER BY created_at DESC";
        $result = $connection->query($query);

        $complaints = [];
        while ($row = $result->fetch_assoc()) {
            $complaints[] = $row;
        }
        echo json_encode($complaints);
    }
} 
elseif ($method === 'POST') {
    // Update complaint response and status
    $data = json_decode(file_get_contents("php://input"), true);

    if (!empty($data['id']) && !empty($data['status']) && isset($data['response'])) {
        $stmt = $connection->prepare("UPDATE complaints SET status = ?, response = ? WHERE id = ?");
        $stmt->bind_param("ssi", $data['status'], $data['response'], $data['id']);
        echo json_encode(["success" => $stmt->execute()]);
    } else {
        echo json_encode(["success" => false]);
    }
}

elseif ($method === 'DELETE') {
    // Delete complaint
    $data = json_decode(file_get_contents("php://input"), true);

    if (!empty($data['id'])) {
        $stmt = $connection->prepare("DELETE FROM complaints WHERE id = ?");
        $stmt->bind_param("i", $data['id']);
        echo json_encode(["success" => $stmt->execute()]);
    } else {
        echo json_encode(["success" => false]);
    }
}
?>
