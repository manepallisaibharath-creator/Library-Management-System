<?php
include 'config.php';
$search = isset($_GET['q']) ? $_GET['q'] : '';
$results = [];
if ($search) {
    $sql = "SELECT * FROM books WHERE title LIKE ? OR author LIKE ?";
    $stmt = $conn->prepare($sql);
    $like_search = "%$search%";
    $stmt->bind_param("ss", $like_search, $like_search);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Books</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <center>
        <h1>Search Books</h1>
        <form method="get">
            Search: <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>"><br><br>
            <input type="submit" value="Search"><br><br>
        </form>
        <?php if ($results): ?>
        <table>
            <tr>
			<th>ID</th>
			<th>Title</th>
			<th>Author</th>
			<th>Available</th>
			</tr>
            <?php foreach ($results as $row): ?>
            <tr>
			<td><?php echo $row['id']; ?></td>
			<td><?php echo $row['title']; ?></td>
			<td><?php echo $row['author']; ?></td>
			<td><?php echo $row['available_quantity']; ?></td>
			</tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
        <a href="index.php">Back</a>
    </center>
</body>
</html>