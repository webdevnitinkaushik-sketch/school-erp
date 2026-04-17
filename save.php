<?php
include 'db.php';

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$father = $_POST['father_name'];
$mother = $_POST['mother_name'];

// Upload photo
$photo = $_FILES['photo']['name'];
$tmp = $_FILES['photo']['tmp_name'];

// Ensure uploads directory exists
if (!is_dir('uploads')) {
    mkdir('uploads');
}

move_uploaded_file($tmp, "uploads/" . $photo);

// Check if parent already exists
$sql_check = "SELECT id FROM parents WHERE father_name = '$father' AND mother_name = '$mother'";
$result = $conn->query($sql_check);

if ($result->num_rows > 0) {
    $parent_id = $result->fetch_assoc()['id'];
} else {
    // Insert new parent
    $sql_parent = "INSERT INTO parents (father_name, mother_name) 
                   VALUES ('$father', '$mother')";
    $conn->query($sql_parent);
    $parent_id = $conn->insert_id;
}

// Insert student
$sql_student = "INSERT INTO students (parent_id, name, email, student_photo)
                VALUES ('$parent_id', '$name', '$email', '$photo')";

$conn->query($sql_student);

header("Location: view.php?id=$parent_id");