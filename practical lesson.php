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


$booking_status = ''; 
$message = ''; 
$details = []; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $student_name = $link->real_escape_string($_POST['student_name']);
    $phone_number = $link->real_escape_string($_POST['phone_number']);
    $lesson_date = $link->real_escape_string($_POST['lesson_date']); 
    $lesson_time = $link->real_escape_string($_POST['lesson_time']);
    $vehicle_type = $link->real_escape_string($_POST['vehicle_type']);

   
    $sql = "INSERT INTO bookings (student_name, phone_number, lesson_date, lesson_time, vehicle_type)
            VALUES ('$student_name', '$phone_number', '$lesson_date', '$lesson_time', '$vehicle_type')";

    
    if ($link->query($sql) === TRUE) {
        $booking_status = 'success';
        $message = "Your Appoinment has been successfully booked.!";
        $details = [
            "Name" => $student_name,
            "Mobile Number" => $phone_number,
            "Date" => $lesson_date,
            "Training Time" => $lesson_time,
            "vehicle Type" => $vehicle_type
        ];
    } else {
        $booking_status = 'error';
        $message = "There was an error while booking the time: " . $link->error;
    }
}
$link->close();
?>

<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driving Lesson Booking</title>
</head>
<body>
    <div class="container">
        <h1>Practical Lesson Booking</h1>

        <?php

        if ($booking_status === 'success') {
            echo '<div class="message success">';
            echo $message;
            echo '</div>';
            echo '<div class="booking-details">';
            foreach ($details as $label => $value) {
                echo '<p><strong>' . htmlspecialchars($label) . ':</strong> ' . htmlspecialchars($value) . '</p>';
            }
            echo '<p>Your Registration and Booking has been Successful.We will contact you shortly.</p>';
            echo '</div>';
            echo '<a href="Home.html" class="back-button"> GO To Home Page</a>'; 
        } elseif ($booking_status === 'error') {
            echo '<div class="message error">';
            echo $message;
            echo '</div>';
            echo '<a href="practical lesson.php" class="back-button">Try Again</a>'; 
        } else {
       
            ?>
            <form action="practical lesson.php" method="POST"> <div class="form-group">
                    <label for="student_name">Name:</label>
                    <input type="text" id="student_name" name="student_name" required>
                </div>

                <div class="form-group">
                    <label for="phone_number">Phone Number :</label>
                    <input type="tel" id="phone_number" name="phone_number" pattern="[0-9]{10}" placeholder="EX: 0712345678" required>
                    <small>Phone Numbers Must Consist of Ten Digits.</small>
                </div>

                <div class="form-group">
                    <label for="lesson_date">Lesson Date:</label>
                    <input type="date" id="lesson_date" name="lesson_date" min="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="lesson_time">Lesson Time:</label>
                    <select id="lesson_time" name="lesson_time" required>
                        <option value="">Select Time</option>
                        <option value="08:00 AM - 09:00 AM">08:00 AM - 09:00 AM</option>
                        <option value="09:00 AM - 10:00 AM">09:00 AM - 10:00 AM</option>
                        <option value="10:00 AM - 11:00 AM">10:00 AM - 11:00 AM</option>
                        <option value="11:00 AM - 12:00 PM">11:00 AM - 12:00 PM</option>
                        <option value="01:00 PM - 02:00 PM">01:00 PM - 02:00 PM</option>
                        <option value="02:00 PM - 03:00 PM">02:00 PM - 03:00 PM</option>
                        <option value="03:00 PM - 04:00 PM">03:00 PM - 04:00 PM</option>
                        <option value="04:00 PM - 05:00 PM">04:00 PM - 05:00 PM</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="vehicle_type">vehicle Type:</label>
                    <select id="vehicle_type" name="vehicle_type" required>
                        <option value="">Select License Type</option>
                        <option value="Car">All Auto/Manual</option>
                        <option value="Motorbike">bike</option>
                        <option value="Three-wheeler">Three-wheeler</option>
                        <option value="Three-wheeler">Car/Van</option>
                    </select>
                </div>

                <button type="submit">Make An Appoinment</button>
            </form>
            <?php
        }
        ?>
    </div>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:rgb(247, 249, 251);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px; 
            box-sizing: border-box; 
             /* BACKGROUND IMAGE FOR THE ENTIRE PAGE */
            background-image: url('tutorial back.jpg'); 
            background-size: cover; 
            background-position: center center; 
            background-repeat: no-repeat; 
            background-attachment: fixed; 
            min-height: 100vh; 
            overflow-x: hidden;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"],
        input[type="tel"],
        input[type="date"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        input[type="date"] {
            cursor: pointer;
        }

        small {
            color: #888;
            font-size: 0.9em;
            margin-top: 5px;
            display: block;
        }

        button {
            background-color:rgb(113, 73, 9);
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 17px;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }

        button:hover {
            background-color:rgb(236, 200, 100);
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }

        .message.success {
            background-color: #d4edda;
            color:rgb(198, 190, 81);
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }


        .booking-details p {
            font-size: 1.1em;
            margin: 8px 0;
            text-align: left;
        }

        .back-button {
            display: inline-block;
            text-align: center;
            margin-top: 25px;
            text-decoration: none;
            background-color:rgb(101, 86, 11);
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color:rgb(241, 225, 122);
        }
       
        </style>
</body>
</html>