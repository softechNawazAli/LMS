<?php 
require('connection.php');

//insert query for student record 
function insertStd($first_name, $last_name,$email,$contactNo,$class)
{
global $conn;

$stmt = $conn->prepare("INSERT INTO sutdents (first_name, last_name,email,contact,class)
    VALUES(?,?,?,?,?)"); 
$stmt->bind_param("sssss",$first_name, $last_name,$email,$contactNo,$class); 
$stmt->execute(); 
$lastInsertedId = $stmt->insert_id;
$stmt->close(); 
return $lastInsertedId;
}
function allStd()
{
    global $conn;
    $data = [];

    $stmt = $conn->prepare("SELECT * FROM sutdents ORDER BY id asc"); 
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    $stmt->close(); 
    return $data;
}


?>