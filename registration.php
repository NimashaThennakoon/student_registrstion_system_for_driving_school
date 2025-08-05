<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db_connection.php'; 

if($link->connect_error){ 
    die("ERROR: Database connection failed: " . $conn->connect_error);
} else {
    echo ""; 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = htmlspecialchars($_POST['fullName']);
    $mobile_number = htmlspecialchars($_POST['mobileNumber']);
    $email = htmlspecialchars($_POST['email']);
    $nic = htmlspecialchars($_POST['nic']);
    $address = htmlspecialchars($_POST['address']);
    $license_type = htmlspecialchars($_POST['licenseType']);

    if (empty($full_name) || empty($mobile_number) || empty($nic) || empty($address) || empty($license_type)) {
        echo "<script>alert('Error: Please fill in all required fields.');</script>";
    } else {
        // SQL to insert data into the 'registrations' table
        $sql = "INSERT INTO registrations (full_name, mobile_number, email, nic, address, license_type)
                VALUES ('$full_name', '$mobile_number', '$email', '$nic', '$address', '$license_type')";

        if ($link->query($sql) === TRUE) {

            echo "<script>alert('Registration Successful! Please Make an Appoinment for Practical Lessons'); window.location.href = 'practical lesson.php';</script>";
        } else {
            echo "<script>alert('Error: " . $sql . "\\n" . $link->error . "');</script>";
        }
    }
}


if ($link !== null) {
    $link->close();
}
?>

<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MANULA DRIVING SCHOOL - Online Registration</title>
    
    
</head>
<body>

    <header class="header">
        <div class="container">
            <div class="logo">MANULA DRIVING SCHOOL - KEKIRAWA</div>
            <nav class="nav">
                <ul>
                    <li><a href="Home.html">HOME</a></li>
                    <li><a href="about.html">ABOUT US</a></li>
                    <li><a href="services.html">SERVICES</a></li>
                    <li><a href="prices.html">PRICES</a></li>
                    <li><a href="Login.php">APPLY NOW</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="registration-form-section">
        <h1>Welcome to Online Registration</h1>

        <div class="important-note">
            <strong>Important</strong>
            <p>Please fill out the form below to register and become a member of the Manula Driving School Family.</p>
        </div>

        <form action="registration.php" method="post"> 
            <div class="form-row">
                <div class="form-group">
                    <label for="fullName">Full Name <span style="color: red;">*</span></label>
                    <input type="text" id="fullName" name="fullName" required>
                </div>
                <div class="form-group">
                    <label for="mobileNumber">Mobile Number <span style="color: red;">*</span></label>
                    <input type="tel" id="mobileNumber" name="mobileNumber" maxlength="10" pattern="[0-9]{10}" placeholder="Ex: 07XXXXXXXX" required>
                    <div class="input-hint" id="mobileNumberHint">0 / 10</div> 
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email">
                </div>
                <div class="form-group">
                    <label for="nic"> NIC <span style="color: red;">*</span></label>
                    <input type="text" id="nic" name="nic" maxlength="12" placeholder="Ex: XXXXXXXXXV or 2000XXXXXXXX" required>
                    <div class="input-hint" id="nicHint">0 / 12</div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 2; /* Make address wider */">
                    <label for="address">Address <span style="color: red;">*</span></label>
                    <textarea id="address" name="address" required></textarea>
                </div>
            </div>

            <div class="form-row" style="margin-top: 40px;">
                <div class="form-group" style="flex: 2;">
                    <label for="licenseType">Select License Type (Driving School Fees) <span style="color: red;">*</span></label>
                    <select id="licenseType" name="licenseType" required>
                        <option value="">Select License Type</option>
                        <option value="all_auto_manual">All Auto/Manual</option>
                        <option value="bike">Bike</option>
                        <option value="car_van">Car/Van</option>
                        <option value="three_wheel">Three Wheel</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
             
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </form>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-column">
                <h3>MANULA LEARNERS</h3>
                <p>📍 24/1, Yakalla Road, Kekirawa.</p>
                <p>📞 076 638 4113</p>
                <p>📱 071 277 0041</p>
                <p>📧 manulalearners@gmail.com</p>
                <p>© Reg.No: DS 1214</p>
            </div>
            <div class="footer-column">
                <h3>Kekirawa Branch</h3>
                <p>24/1,</p>
                <p>Yakalla Road,</p>
                <p>Kekirawa.</p>
                <p>📞 071 277 0041</p>
                <p>© Reg.No: DS 1214</p>
            </div>
        </div>
    </footer>

    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color:rgb(245, 245, 246); 
            color:rgb(143, 86, 36);
            background-image: url('banner 2.jpg'); 
            background-size: cover; 
            background-position: center center; 
            background-repeat: no-repeat; 
            background-attachment: fixed; 
            min-height: 100vh; 
            overflow-x: hidden;
        }

        .container {
            max-width: 1000px; 
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styling */
        .header {
            background-color:rgb(247, 247, 247); 
            color: #333;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #333; 
        }

        .nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        .nav ul li {
            margin-left: 25px;
        }

        .nav ul li a {
            color: #333;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .nav ul li a:hover {
            color:rgb(112, 85, 18); 
        }

        /* Main Content - Registration Form Styling */
        .registration-form-section {
            background-color: #fff;
            padding: 40px;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-radius: 8px;
            max-width: 800px; 
            margin-left: auto;
            margin-right: auto;
        }

        .registration-form-section h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .important-note {
            background-color: #ffe0e0;
            border-left: 5px solid #ff4d4d;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #cc0000;
        }

        .important-note strong {
            display: block;
            margin-bottom: 5px;
            font-size: 16px;
            color: #990000;
        }

        /* Form Layout */
        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            flex: 1;
            min-width: 
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
            font-size: 15px;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group textarea,
        .form-group select {
            width: calc(100% - 20px); 
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .form-group textarea {
            resize: vertical; 
            min-height: 80px;
        }

       
        .input-hint {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
            text-align: right;
            padding-right: 10px;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            justify-content: flex-end; 
            gap: 15px;
            margin-top: 30px;
        }

        .form-actions .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .form-actions .btn-primary {
            background-color:rgb(136, 87, 3);
            color: white;
        }

        .form-actions .btn-primary:hover {
            background-color:rgb(92, 58, 11);
        }

        .form-actions .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .form-actions .btn-secondary:hover {
            background-color: #5a6268;
        }


        /* Footer Styling */
        .footer {
            background-color: #333; 
            color: #fff;
            padding: 40px 0;
            margin-top: 30px;
        }

        .footer .container {
            display: flex;
            flex-wrap: wrap; 
            justify-content: space-around;
            gap: 30px; 
        }

        .footer-column {
            flex: 1; 
            min-width: 250px; /
            padding: 10px;
        }

        .footer-column h3 {
            color: rgb(161, 139, 81);
            margin-bottom: 15px;
            font-size: 20px;
        }

        .footer-column p {
            margin-bottom: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0; 
            }
            .form-group {
                min-width: 100%; 
                margin-bottom: 20px;
            }
            .form-actions {
                flex-direction: column;
                align-items: stretch; 
            }
            .form-actions .btn {
                width: 100%;
                margin-bottom: 10px;
            }
            .footer .container {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .footer-column {
                min-width: unset;
                width: 100%;
            }
            .nav ul {
                flex-direction: column; 
                align-items: flex-start;
                margin-top: 15px;
            }
            .nav ul li {
                margin-left: 0;
                margin-bottom: 10px;
            }
            .header .container {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
    <script>
        // count NIC & Mobile Number
        function updateCharCount(inputId, countId, maxLength) {
            const inputElement = document.getElementById(inputId);
            const countElement = document.getElementById(countId);
            
            // Set initial count if input already has a value
            if (inputElement && countElement) {
                const initialLength = inputElement.value.length;
                countElement.textContent = ${initialLength} / ${maxLength};

                inputElement.addEventListener('input', () => {
                    const currentLength = inputElement.value.length;
                    countElement.textContent = ${currentLength} / ${maxLength};
                });
            }
        }

    
    </script>

</body>
</html>