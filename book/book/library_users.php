<?php
include 'config.php';
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Users</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <center>
        <h1>Users</h1>
        <table>
            <tr>
			<th>ID</th>
			<th>Name</th>
			<th>Email</th>
			<th>Status</th>
			</tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
					<td>{$row['id']}</td>
					<td>{$row['name']}</td>
					<td>{$row['email']}</td>
					<td>{$row['membership_status']}</td>
					</tr>";
                }
            } else {
                echo "<tr>
				<td colspan='4'>No users</td>
				</tr>";
            }
            $conn->close();
            ?>
        </table>
    </center>
</body>
</html>