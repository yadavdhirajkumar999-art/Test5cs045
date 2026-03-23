<?php
// 🔹 Database connection (PUT YOUR DETAILS HERE)
$servername = "mi-linux.wlv.ac.uk";
$username = "2437617";
$password = "@dhiraj789";   // your database password
$dbname = "db2437617";

$conn = new mysqli($servername, $username, $password, $dbname);

// 🔹 Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🔹 SQL query
$sql = "SELECT * FROM books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Books List</title>
</head>
<body>

<h2>Books Table</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Book Name</th>
        <th>Genre</th>
        <th>Price</th>
        <th>Date of Release</th>
    </tr>

    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row['book_name'] . "</td>
                    <td>" . $row['genre'] . "</td>
                    <td>£" . $row['price'] . "</td>
                    <td>" . $row['date_of_release'] . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No data found</td></tr>";
    }
    ?>

</table>

</body>
</html>

<?php
$conn->close();
?>