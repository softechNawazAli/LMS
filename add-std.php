<?php 
    require('connection.php');
    require('crud-std.php');
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $contactNo = $_POST['contactNo'];
        $class = $_POST['class'];

    $lastId = insertStd($fname,$lname,$email,$contactNo,$class); 
        
    echo "<script>alert('std record saved ". $lastId ."');</script>";
        
    mysqli_close($conn);
    // $sql = "
    // INSERT INTO sutdents (first_name, last_name,email,contact,class) Values
    // ('$fname','$lname','$email','$contactNo','$class');
    // ";
    // if(mysqli_query($conn,$sql) === TRUE){
    //     $lastInsertedId = mysqli_insert_id($conn); 
    //     echo "<script>alert('std record saved ". $lastInsertedId ."');</script>";
    // }else{
    //     echo "Error: " . mysqli_error($conn);
    // }    
 }

?>

<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        
        <div class="container-fluid col-6">
        <main>
            <h1>Add Student Form</h1>
        <form action="add-std.php" method="post">
             <div class="mb-3">
                <label for="fname" class="form-label">Name</label>
                <input
                    type="text"
                    class="form-control"
                    name="fname"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
                <small id="helpId" class="form-text text-muted">First Name e.g Muhammad</small>
            </div>
            
        <div class="mb-3">
            <label for="lname" class="form-label">Last Name</label>
            <input
                type="text"
                class="form-control"
                name="lname"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
            <small id="helpId" class="form-text text-muted">Last Name e.g Ali</small>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="text"
                class="form-control"
                name="email"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
            <small id="helpId" class="form-text text-muted">e.g example@example.com</small>
        </div>
        <div class="mb-3">
            <label for="contactNo" class="form-label">Contact No.</label>
            <input
                type="text"
                class="form-control"
                name="contactNo"
                id=""
                aria-describedby="helpId"
                placeholder=""
            />
            <small id="helpId" class="form-text text-muted">e.g 0321-1234567</small>
        </div>
        <div class="mb-3">
            <label for="class" class="form-label">Class</label>
            <select
                class="form-select form-select-lg"
                name="class"
                id=""
            >
                <option selected>Select one</option>
                <option value="WD">Web Development</option>
                <option value="EC">E-Commerce</option>
                <option value="DM">Digital Marketing</option>
            </select>
        </div>
        <button
            name="submit"
            type="submit"
            class="btn btn-primary"
        >
            Save
        </button>
        
        </form>
           
        
        </main>    
        </div>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
