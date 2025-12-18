<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $membership_status = $_POST['membership_status'];

    $sql = "INSERT INTO users (name, email, phone, membership_status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $phone, $membership_status);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <center>
        <h1>Add New User</h1>
        <form method="post">
            Name: <input type="text" name="name" required><br>
            Email: <input type="email" name="email" required><br>
            Phone: <input type="text" name="phone"><br>
            Membership Status: 
            <select name="membership_status" required>
                <option value="active">Active</option>
                <option value="suspended">Suspended</option>
            </select><br>
            <input type="submit" value="Add User">
        </form>
        <a href="index.php">Back to Dashboard</a>
    </center>
</body>
</html>