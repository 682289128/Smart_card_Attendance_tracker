<?php
session_start();
include('database.php'); // Include your database connection file

$response = ['success' => false, 'message' => '', 'profile_picture_path' => ''];

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture'])) {
    $user_id = $_SESSION['teacher_id']; // Assuming the user ID is stored in the session
    $target_dir = "uploads/"; // Directory where images will be stored
    $file_name = basename($_FILES['profile_picture']['name']);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validate file type
    $check = getimagesize($_FILES['profile_picture']['tmp_name']);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        $response['message'] = "File is not an image.";
        $uploadOk = 0;
    }

    // Validate file size
    if ($_FILES['profile_picture']['size'] > 2000000) {
        $response['message'] = "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow only specific formats
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        $response['message'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Upload file if all checks pass
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
            $sql = "UPDATE users SET profile_pic = ? WHERE id = ?";
            $stmt = $connection->prepare($sql);
            $stmt->bind_param("si", $target_file, $user_id);

            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = "Profile picture updated successfully.";
                $response['profile_picture_path'] = $target_file;
            } else {
                $response['message'] = "Error updating database: " . $connection->error;
            }
            $stmt->close();
        } else {
            $response['message'] = "Sorry, there was an error uploading your file.";
        }
    }

    echo json_encode($response);
    exit();
}

// Fetch profile picture path
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $user_id = $_SESSION['teacher_id'];
    $sql = "SELECT profile_pic FROM users WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $response['profile_picture_path'] = $row['profile_pic'];
    } else {
        $response['profile_picture_path'] = 'uploads/default-profile.jpg'; // Default image if not set
    }

    echo json_encode($response);
    exit();
}
?>
