<?php 
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $name   = empty($_POST["name"]) ? "" : sanitize($_POST["name"]);
    $email  = empty($_POST["email"]) ? "" : sanitize($_POST["email"]);
    $url    = empty($_POST["url"]) ? "" : sanitize($_POST["url"]);
    $gender = empty($_POST["gender"]) ? "" : sanitize($_POST["gender"]);
    $comment= empty($_POST["comment"]) ? "" : sanitize($_POST["comment"]);
}
function sanitize($data){
    $data = trim($data); 
    $data = htmlspecialchars($data); 
    $data = stripslashes($data); 
    return $data; 

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Form</title>
        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    
</head>
<body>
    <h1>PHP Forms handling</h1>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);  ?>" method="post" class="">
<div class="col-6 container-fluid">
        <div class="mb-3">
        <label for="" class="form-label">Name</label>
        <input
            type="text"
            class="form-control"
            name="name"
            id=""
            value="<?php echo empty($name)?"":$name;  ?>"
            aria-describedby="helpId"
            placeholder="Please insert your name"
        />
        <small id="helpId" class="form-text text-muted">Please insert your name e.g Nawaz</small>        
    </div>
        <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                name="email"
                id=""
                value="<?php echo empty($email)?"":$email;  ?>"
                aria-describedby="emailHelpId"
                placeholder="abc@mail.com"
            />
            <small id="emailHelpId" class="form-text text-muted"
                >Help text</small
            >
        </div>
            <div class="mb-3">
                <label for="" class="form-label">Website Link</label>
                <input
                    type="text"
                    class="form-control"
                    name="url"
                    id="url"
                    value="<?php echo empty($url)?"":$url;  ?>"
                    aria-describedby="helpId"
                    placeholder=""
                />
                <small id="helpId" class="form-text text-muted">e.g www.google.com</small>
            </div>
        <div class="form-check form-check-inline">
            <input
                class="form-check-input"
                type="radio"
                name="gender"
                id=""
                value="Male"
                <?php if(isset($gender) && $gender ==='Male'){echo 'checked';}?>
            />
            <label class="form-check-label" for="">Male</label>
        </div>
        <div class="form-check form-check-inline">
            <input
                class="form-check-input"
                type="radio"
                name="gender"
                id=""
                value="Female"
                <?php if(isset($gender) && $gender==='Female'){echo 'checked';}?>
            />
            <label class="form-check-label" for="">Female</label>
        </div>
        <div class="form-check form-check-inline">
            <input
                class="form-check-input"
                type="radio"
                name="gender"
                id=""
                value="Other"
                <?php if(isset($gender) && $gender==='Other'){echo 'checked';}?>                
            />
            <label class="form-check-label" for="">Other</label>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Comment</label>
            <textarea class="form-control" name="comment" id="" rows="3">
                <?php echo empty($comment)?"":$comment; ?>
            </textarea>
        </div>
        <button
            type="submit"
            class="btn btn-primary"
            name="submit"
        >
            Submit
        </button>
        
</div>
<div class="container-fluid col-6">
    <h3>Name:</h3><?php echo empty($name)?"":$name; ?>
    <h3>Email:</h3><?php echo empty($email)?"":$email; ?>
    <h3>Website</h3><?php echo empty($url)?"":$url; ?>
    <h3>Gender:</h3><?php echo empty($gender)?"":$gender; ?>
    <h3>Comment:</h3><?php echo empty($comment)?"":$comment; ?>
</div>
        
    </form>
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