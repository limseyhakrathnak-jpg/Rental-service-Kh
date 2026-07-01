<?php 
    // step 1: connect php to mysql database paragonShopDB
    $conn = new mysqli("localhost","root","","rentalKH", 3306);
    if($conn->connect_error){
        die ("can't connect to paragonShopDB");
    }
    // check if users make a request to backEnd
    // user click signIn button
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $confirmPassword = $_POST['confirmpassword'];
        if($password !== $confirmPassword){
            echo "login sucessful"
            echo "<a href='login.php'>Back</a>";
            exit();
        }else{
            echo "Password is not matche! ";
        }
        $sql = "INSERT into users(name, password) 
            VALUES('$username','$password')";
        if(mysqli_query($conn, $sql)){
            header("location: login.php");
            exit();
        } else {
            echo "insert fail";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Chelsea+Market&family=Grenze+Gotisch:wght@100..900&family=Neucha&family=Odibee+Sans&family=Saira+Semi+Condensed:wght@100;200;300;400;500;600;700;800;900&family=ZCOOL+QingKe+HuangYou&display=swap" rel="stylesheet">
    <style>
        h2{
        font-family: 'Odibee Sans';
        font-size: 50px;
        color: brown;
        }
        .card{
            background-color: #ffffff;
        }

    </style>

</head>
<body>
     <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-5">
                <div class="card shadow p-4 rounded-4">
                    <form method="post"> 
                        <h2 class="text-center mb-4">Sign Up</h2>
                        <div class="form-group mb-3">
                        <label><b>Username</b></label>
                        <input type="text" class="form-control" placeholder="Enter name" name="username" required>
                        </div>
                        <div class="form-group mb-3">
                        <label><b>Email</b></label>
                        <input type="text" class="form-control"  name="email" placeholder="Enter email" required>
                        </div>
                        <div class="form-group mb-3">
                        <label><b>Password</b></label>
                        <input type="text" class="form-control" name="password" placeholder="Enter password"required>
                        </div>
                        <div class="form-group mb-3">
                        <label><b>Confirm Password</b></label>
                        <input type="text" class="form-control" name="confirmPassword" placeholder="Enter password"required>
                        </div>
                        
                        <div class="d-grid mb-3">
                        <button class="btn-primary" name="signin">Sign In</button>
                        </div>
                        
                        

                    </form>

                </div>

            </div>

        </div>

    </div>
    
</body>
</html>