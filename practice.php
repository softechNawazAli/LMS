<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>PHP form Practice</h1>
    <form action="practice.php" method="post">
        <span>Name:</span><input type="text" name="Name" id="name"><br>
        <span>Email:</span><input type="text" name="Email" id="email">
        <input type="submit" value="Submit">
    </form>
<?php 
    if(isset($_SERVER['REQUEST_METHOD']) == 'POST'){
        $name = isset($_POST['Name']) ? htmlspecialchars($_POST['Name']) : '';
        $email =htmlspecialchars($_POST['Email']);

        echo $name .''.$email.'';
    }

?>
</body>
</html>