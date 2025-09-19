<?php
// CRUD Examples with Associative Arrays

// Create: Add a new person to the array
$people = [];
$people["john_doe"] = [
    "first_name" => "John",
    "last_name" => "Doe",
    "age" => 30
];

// Read: Access and display a person's information
if (isset($people["john_doe"])) {
    echo "Name: " . $people["john_doe"]["first_name"] . " " . $people["john_doe"]["last_name"] . "\n";
    echo "Age: " . $people["john_doe"]["age"] . "\n";
}

// Update: Change the age of the person
$people["john_doe"]["age"] = 31;

// Verify update
echo "Updated Age: " . $people["john_doe"]["age"] . "\n";

// Delete: Remove the person from the array
unset($people["john_doe"]);

// Check if deletion was successful
if (!isset($people["john_doe"])) {
    echo "john_doe has been deleted.\n";
}


// Example 5: Using array_keys() to get all keys
$keys = array_keys($person);
echo "Keys: " . implode(", ", $keys) . "\n";

// Example 6: Using array_values() to get all values
$values = array_values($person);
echo "Values: " . implode(", ", $values) . "\n";

// Example 7: Using array_key_exists() to check if a key exists
$exists = array_key_exists("age", $person);
echo "Age exists: " . ($exists ? "Yes" : "No") . "\n";

// Example 8: Using array_search() to find the key of a value
$key = array_search("Doe", $person);
echo "Key for Doe: " . $key . "\n";

// Database CRUD Examples using MySQLi

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . "\n");
}

// CREATE: Insert a new user
$sql = "INSERT INTO users (first_name, last_name, age) VALUES ('Alice', 'Smith', 25)";
if ($conn->query($sql) === TRUE) {
    echo "New user created successfully\n";
} else {
    echo "Error: " . $sql . "\n" . $conn->error . "\n";
}

// READ: Select and display users
$sql = "SELECT id, first_name, last_name, age FROM users";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Name: " . $row["first_name"] . " " . $row["last_name"] . " - Age: " . $row["age"] . "\n";
    }
} else {
    echo "No users found\n";
}

// UPDATE: Update a user's age
$sql = "UPDATE users SET age = 26 WHERE first_name = 'Alice' AND last_name = 'Smith'";
if ($conn->query($sql) === TRUE) {
    echo "User updated successfully\n";
} else {
    echo "Error updating user: " . $conn->error . "\n";
}

// DELETE: Delete a user
$sql = "DELETE FROM users WHERE first_name = 'Alice' AND last_name = 'Smith'";
if ($conn->query($sql) === TRUE) {
    echo "User deleted successfully\n";
} else {
    echo "Error deleting user: " . $conn->error . "\n";
}

$conn->close();

?>

bs5