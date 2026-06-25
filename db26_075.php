<!DOCTYPE html>
<html>
<body>
<h1> My friends</h1>
<?php
$servername = "localhost";
$username = "db26_075";
$password = "db26_075";
$dbName   = "db26_075_myFriend";

$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "select * from friend";
$result =$conn->query($sql);
while($row = $result->fetch_assoc())
{
    echo "$row[id] => $row[firstName] $row[lastName] $row[nickname] $row[Age] $row[Year] <br>";
}
$conn->close();
?>
</body>
</html>
