<?php
$servername = "localhost";
$username = "root"; // default for XAMPP
$password = "";     // default for XAMPP
$dbname = "registration_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$college = $_POST['college'];

$check_sql = "SELECT * FROM registrations WHERE email = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo '<h2 style="color: red; text-align:center; margin-top:20px;">⚠️ You are already registered!</h2>';
} else {
    if(isset($_FILES['screenshot'])){
        $file_name = $_FILES['screenshot']['name'];
        $file_tmp = $_FILES['screenshot']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $extensions = array("jpeg", "jpg", "png");

        if(in_array($file_ext, $extensions) === false){
            echo "Only JPEG, JPG, PNG files are allowed.";
        } else {
            $upload_path = "uploads/" . $file_name;
            move_uploaded_file($file_tmp, $upload_path);

            $insert_sql = "INSERT INTO registrations (name, phone, email, college, screenshot) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("sssss", $name, $phone, $email, $college, $upload_path);
            $stmt->execute();

            echo '<h2 style="color: green; text-align:center; margin-top:20px;">✅ Registration Successful!</h2>';
        }
    }
}

$conn->close();
?>
