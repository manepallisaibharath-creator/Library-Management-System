<?php
include 'config.php';
$sql = "SELECT * FROM books WHERE available_quantity > 0";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Available Books</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <center>
        <h1>Available Books</h1>
        <table>
            <tr>
			<th>ID</th>
			<th>Title</th>
			<th>Author</th>
			<th>Available Qty</th>
			</tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
					<td>{$row['id']}</td>
					<td>{$row['title']}</td>
					<td>{$row['author']}</td>
					<td>{$row['available_quantity']}</td>
					</tr>";
                }
            } else {
                echo "<tr>
				<td colspan='4'>No books available</td>
				</tr>";
            }
            ?>
        </table>
    </center>
</body>
</html>