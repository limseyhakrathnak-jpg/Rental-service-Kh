<?php 
    session_start();
    // step 1: connect php to mysql database rentalKH
    $conn = new mysqli("localhost", "root", "", "rentalKH", 3306);
    if($conn->connect_error){
        die("can't connect to rentalKH");
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = $_POST['username'];
        $password = $_POST['password'];

        // FIXED: Use a WHERE clause to search only for the typed username instead of pulling the whole database
        $sql = "SELECT * FROM users WHERE name = '$username' AND password = '$password' LIMIT 1";
        $result = $conn->query($sql);

        // Check if a matching record was found
        if($result && $result->num_rows > 0){ // Wait, checking if num_rows > 0
        }
        
        // Let's do it cleanly:
        if($result && $result->num_rows > 0){
            $row = $result->fetch_assoc();
            
            // Set sessions
            $_SESSION['username'] = $row['name'];
            
            // Redirect to service page
            header("Location: Service.php");
            exit();
        } else {
            // Display error inside a Bootstrap alert cleanly later, or as a variable
            $error_msg = "Username or password incorrect!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Chelsea+Market&family=Odibee+Sans&family=Saira+Semi+Condensed:wght@100;200;300;400;500;600;700;800;900&family=ZCOOL+QingKe+HuangYou&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        h2 {
            font-family: 'Odibee Sans', sans-serif;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-5">
                <div class="card shadow p-4 rounded-4">
                    <form method="post"> 
                        <h2 class="text-center mb-4">Welcome to <br>JOUL Rental Service</h2>
                        
                        <?php if(isset($error_msg)): ?>
                            <div class="alert alert-danger text-center py-2"><?php echo $error_msg; ?></div>
                        <?php endif; ?>

                        <div class="form-group mb-3">
                            <label><b>Username</b></label>
                            <input type="text" name="username" class="form-control" placeholder="Enter name" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label><b>Password</b></label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                        </div>
                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">No account? <a href="signin.php">Sign up now</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>