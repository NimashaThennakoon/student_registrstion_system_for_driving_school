<!DOCType html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <?php
   
    session_start();


    require_once 'db_connection.php'; 

    $username = $password = "";
    $username_err = $password_err = $login_err = "";

    
    if($_SERVER["REQUEST_METHOD"] == "POST"){


        if(empty(trim($_POST["username"]))){
            $username_err = "Please Enter The Username."; 
        } else{
            $username = trim($_POST["username"]);
        }

       
        if(empty(trim($_POST["password"]))){
            $password_err = "Please Enter The Password."; 
        } else{
            $password = trim($_POST["password"]);
        }

      
        if(empty($username_err) && empty($password_err)){
           
           
            $sql = "SELECT id, username, password FROM users WHERE username = ?";

          
            if($stmt = mysqli_prepare($link, $sql)){
               
              
                mysqli_stmt_bind_param($stmt, "s", $param_username);
                
             
                $param_username = $username;
                
            
                if(mysqli_stmt_execute($stmt)){
                  
                    
                    mysqli_stmt_store_result($stmt);

                   
                    if(mysqli_stmt_num_rows($stmt) == 1){
                        
             
                        mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                        if(mysqli_stmt_fetch($stmt)){
                           
                            if(password_verify($password, $hashed_password)){
                                
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["username"] = $username;

                        
                                header("location: registration.php"); 
                                exit(); 
                            } else{
                             
                                $login_err = "Invalid username or password."; 
                            }
                        }
                    } else{
                       
                        $login_err = "Invalid username or password.";
                    }
                } else{
              
                    $login_err = "Please Try Again."; 
                }
            } else{
               
                $login_err = "Please Try Again."; 
            }
           
            mysqli_stmt_close($stmt);
        }

    } 
    ?>

    <section id="home">
        <div class="wrapper">
            <form action="" method="post"> 
                <h1>Login</h1>

                <?php 
                if(!empty($login_err)){
                    echo '<div style="color: red; text-align: center; margin-bottom: 10px;">' . $login_err . '</div>';
                } 
                ?>

                <div class="input-box">
                    <input type="text" placeholder="Username" required name="username" value="<?php echo htmlspecialchars($username); ?>">
                    <i class='bx bxs-user'></i>
                    <?php 
                    if(!empty($username_err)){
                        echo '<div style="color: red; font-size: 12px; text-align: center; margin-top: 5px;">' . $username_err . '</div>';
                    } 
                    ?>
                </div>

                <div class="input-box">
                    <input type="password" placeholder="Password" required name="password">
                    <i class='bx bxs-lock-alt'></i>
                    <?php 
                    if(!empty($password_err)){
                        echo '<div style="color: red; font-size: 12px; text-align: center; margin-top: 5px;">' . $password_err . '</div>';
                    } 
                    ?>
                </div>

                <button type="submit" class="btn">Login</button> 

                <div class="register-link">
                    <p>Don't have an account?<a href="register(login).php">Register</a></p>
                </div>
            </form>
        </div>
    </section>
</body>

<style>
/* CSS කෝඩ් එක එලෙසම තබන්න */
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.3),#121414),url('banner 2.jpg') no-repeat;
    background-size: cover;
    background-position: center;
     
}
.wrapper{
    width: 420px;
    background:transparent;
    border: 2px solid rgb(255,255,255, .2);
    backdrop-filter:blur(20px);
    box-shadow: 0 0 10px rgba(0,0,0, .2);
    color: #fff;
    border-radius: 10px;
    padding: 30px 40px;
}
.wrapper h1{
    font-size: 36px;
    text-align: center;
}
.wrapper .input-box{
    position: relative;
    width: 100%;
    height: 50px;
     margin: 30px 0;
}
.input-box input{
    width: 100%;
    height: 100%;
    background: transparent;
    border: none;
    outline: none;
    border: 2px solid rgb(255,255,255, .2);
    border-radius: 40px;
    font-size: 16px;
    color: #fff;
    padding: 20px 45px 20px 20px;
}
.input-box input::placeholder{
    color: #fff;
}
.input-box i{
    position:absolute;
    right: 20px;
    top: 50%;
    transform:translateY(-50%);
    font-size: 20px;
 }
 
 .wrapper .btn{
    width: 100%;
    height: 45px;
    background: #fff;
    border: none;
    outline: none;
    border-radius: 40px;
    box-shadow: 0 0 10px rgba(0,0,0, .1);
    cursor: pointer;
    font-size: 16px;
    color: #333;
    font-weight: 600;
 }
 .wrapper .register-link{
    font-size: 14.5px;
    text-align: center;
    margin-top: 20px;
 }
 .register-link p a{
    color: #fff;
    text-decoration: none;
    font-weight: 600;
 }
 .register-link p a:hover{
    text-decoration: underline;
 }
</style>

</html>