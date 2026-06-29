<?php
/*
  PURPOSE: Demonstrates a raw PHP + MySQL connection using mysqli,
  without WordPress's $wpdb abstraction. Shows what's happening
  "under the hood" when WordPress queries its database.
*/

header('Content-Type: text/html');
echo "PHP is working<br>";

// Connect to MySQL: host, username, password, database name, port
// (port is required here because Local assigns a non-default port,
// not the standard 3306)
$conn = new mysqli('127.0.0.1', 'root', 'root', 'local', 10005);

if ($conn->connect_error) {
    // Stop execution immediately if the connection itself failed
    die('Connection failed: ' . $conn->connect_error);
}

echo "Connected successfully<br>";

// Run the query - returns a result object we can loop over
$result = $conn->query("SELECT * FROM contacts");

echo "Number of rows found: " . $result->num_rows . "<br>";

// fetch_assoc() pulls one row at a time as an associative array,
// where keys match the EXACT column names from the database
// (case-sensitive - this caught me out with Name vs name earlier)
while ($row = $result->fetch_assoc()) {
    echo $row['Name'] . ' - ' . $row['E-Mail'] . '<br>';
}

// Always close the connection when done
$conn->close();