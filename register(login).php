<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db_connection.php'; 

if($link->connect_error){ 
    die("ERROR: Database connection failed: " . $link->connect_error);
} else {
    echo ""; 
}

$username = ""; 
$password = "";
$confirm_password = "";
$username_err = "";
$password_err = "";
$confirm_password_err = "";
$general_err = ""; 

if($_SERVER["REQUEST_METHOD"] == "POST"){ 
    echo ""; 

  
    if(empty(trim($_POST["username"]))){
        $username_err = "Please Enter The Username.";
        echo "";
    } else {
        echo "";
        $sql = "SELECT id FROM users WHERE username = ?";
        echo ""; 

    
        if($stmt = mysqli_prepare($link, $sql)){ 
            echo "";
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = trim($_POST["username"]);

            if(mysqli_stmt_execute($stmt)){
                echo "";
                mysqli_stmt_store_result($stmt);

                if(mysqli_stmt_num_rows($stmt) == 1){
                    $username_err = "This User Name is Alrady in use.";
                    echo "";
                } else{
                    $username = trim($_POST["username"]);
                    echo "";
                }
            } else{
                $general_err = "An error occurred. Please try again. (Execute error: " . mysqli_stmt_error($stmt) . ")";
                echo "";
            }
        } else {
            $general_err = "SQL statement Preparation error. (Prepare error: " . mysqli_error($link) . ")"; 
            echo "";
        }
        mysqli_stmt_close($stmt);
    }

  
    if(empty(trim($_POST["password"]))){
        $password_err = "Please Enter The Pasword.";
        echo "";
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "The Password must be longer than 6 characters.";
        echo "";
    } else{
        $password = trim($_POST["password"]);
        echo "";
    }

 
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Confirm Password.";
        echo "";
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "The Password does not match.";
            echo "";
        } else {
            echo "";
        }
    }

   
    if(empty($username_err) && empty($password_err) && empty($confirm_password_err) && empty($general_err)){
        echo "";
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";

        if($stmt = mysqli_prepare($link, $sql)){ 
            echo "";
            mysqli_stmt_bind_param($stmt, "ss", $param_username, $param_password);
            $param_username = $username;
            $param_password = password_hash($password, PASSWORD_DEFAULT); 

            if(mysqli_stmt_execute($stmt)){
                echo "";
                header("location: Login.php"); 
                exit();
            } else{
                $general_err = "There wasa an error whilebregistering. Please try again (Insert Execute error: " . mysqli_stmt_error($stmt) . ")";
                echo "";
            }
        } else {
            $general_err = "INSERT SQL statement A Configaration Error. (Insert Prepare error: " . mysqli_error($link) . ")"; // මෙහිදීත් $conn භාවිතා කරයි
            echo "";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "";
    }
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Driving School</title>
</head>
<body>
    <div class="container">
        <div class="register-box">
            <h2>Register for Login</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <?php if (!empty($general_err)): ?>
                    <div class="error-message" style="text-align: center; margin-bottom: 15px;"><?php echo $general_err; ?></div>
                <?php endif; ?>

                <div class="input-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($username); ?>">
                    <?php if (!empty($username_err)): ?>
                        <div class="error-message"><?php echo $username_err; ?></div>
                    <?php endif; ?>
                </div>
                <div class="input-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    <?php if (!empty($password_err)): ?>
                        <div class="error-message"><?php echo $password_err; ?></div>
                    <?php endif; ?>
                </div>
                <div class="input-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <?php if (!empty($confirm_password_err)): ?>
                        <div class="error-message"><?php echo $confirm_password_err; ?></div>
                    <?php endif; ?>
                </div>
                <button type="submit" class="register-button">Register</button>
            </form>
            <p class="login-link">Already have an account? <a href="Login.php">Login here</a></p>
        </div>
    </div>
</body>
<style>
/* ඔබගේ CSS කේතය මෙතනට එනවා */
body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    background-image: url('banner 2.jpg'); 
    background-size: cover; 
    background-position: center center; 
    background-repeat: no-repeat; 
    background-attachment: fixed; 
    min-height: 100vh; 
    overflow-x: hidden;
}

.container {
    padding: 20px;
    width: 100%;
    max-width: 400px;
}

.register-box {
    background-color: #ffffff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.register-box h2 {
    color:rgb(125, 88, 16);
    margin-bottom: 30px;
}

.input-group {
    margin-bottom: 20px;
    text-align: left;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #555;
}

.input-group input[type="text"],
.input-group input[type="password"] {
    width: calc(100% - 20px);
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

.register-button {
    background-color:rgb(100, 60, 9);
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 18px;
    width: 100%;
    margin-top: 20px;
    transition: background-color 0.3s ease;
}

.register-button:hover {
    background-color:rgb(144, 132, 40);
}

.login-link {
    margin-top: 20px;
    font-size: 14px;
    color: #666;
}

.login-link a {
    color:rgb(84, 54, 9);
    text-decoration: none;
    font-weight: bold;
}

.login-link a:hover {
    text-decoration: underline;
}

/* Error message styles */
.error-message {
    color: red;
    font-size: 0.9em;
    margin-top: 5px;
    text-align: left;
}
</style>
</html>