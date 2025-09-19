<?php 
$database = "learning";
$server = "localhost"; 
$username = "root";
$password = ""; 

$conn = new mysqli($server, $username, $password, $database);    

if(mysqli_error($conn)){
    die("connection failed" . mysqli_error($conn)); 
}

$query = "CREATE DATABASE IF NOT EXISTS learning";
if(mysqli_query($conn,$query) != TRUE){
    echo "There is an error: " . mysqli_error($conn); 
}

$std_table_query = "
CREATE TABLE IF NOT EXISTS sutdents(
id int(6) unsigned auto_increment primary key,
first_name varchar(30) not null, 
last_name varchar(30) not null,
email varchar(100) not null, 
contact varchar(15) not null,
class varchar(15) not null,
active varchar(5) default 'True'
);
";
if(mysqli_query($conn,$std_table_query) != true){
    echo mysqli_error($conn);
}
// $insert_query = "INSERT INTO sutdents(
// first_name, last_name,email,contact,class,active)
// VALUES
// ('Muhammad','Jamil','muhammadjamil@gmail.com','022222','web','TRUE')
// ";
// if(mysqli_query($conn,$insert_query) != TRUE){
//     echo "error:" . mysqli_error($conn); 
// }
?>