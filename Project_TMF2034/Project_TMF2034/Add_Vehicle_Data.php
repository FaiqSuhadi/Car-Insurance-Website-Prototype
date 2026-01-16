<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "assign1_gp9";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

error_reporting(E_ALL);
ini_set('display_errors', 1);


$policyholder_id = $vehicle_registration_no = $vehicle_type = '';
$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $policyholder_id = trim($_POST['Policyholder_ID']);
    $vehicle_registration_no = trim($_POST['Vehicle_Registration_No']);
    $vehicle_type = trim($_POST['Vehicle_Type']);

    if (!empty($policyholder_id) && !empty($vehicle_registration_no) && !empty($vehicle_type)) {
        $checkPolicyholderQuery = "SELECT * FROM policyholder WHERE Policyholder_ID = ?";
        $stmt = mysqli_prepare($conn, $checkPolicyholderQuery);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $policyholder_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                $checkVehicleQuery = "SELECT * FROM vehicle WHERE Vehicle_Registration_No = ?";
                $stmt = mysqli_prepare($conn, $checkVehicleQuery);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "s", $vehicle_registration_no);
                    mysqli_stmt_execute($stmt);
                    $vehicleResult = mysqli_stmt_get_result($stmt);

                    if (mysqli_num_rows($vehicleResult) > 0) {
                        $error_message = "Vehicle with Registration Number '$vehicle_registration_no' already exists.";
                    } else {
                        $insertQuery = "INSERT INTO vehicle (Policyholder_ID, Vehicle_Registration_No, Vehicle_Type) VALUES (?, ?, ?)";
                        $stmt = mysqli_prepare($conn, $insertQuery);
                        if ($stmt) {
                            mysqli_stmt_bind_param($stmt, "sss", $policyholder_id, $vehicle_registration_no, $vehicle_type);

                            if (mysqli_stmt_execute($stmt)) {
                                $success_message = "Vehicle with Registration Number '$vehicle_registration_no' has been successfully added.";
                            } else {
                                $error_message = "Error adding vehicle: " . mysqli_error($conn);
                            }
                        } else {
                            $error_message = "Failed to prepare vehicle insertion query.";
                        }
                    }
                } else {
                    $error_message = "Failed to prepare vehicle check query.";
                }
            } else {
                $error_message = "Policyholder ID does not exist. Please register the policyholder first.";
            }
        } else {
            $error_message = "Failed to prepare policyholder check query.";
        }
    } else {
        $error_message = "All fields are required. Please fill out the form completely.";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }
        header {
            background-color: #4CAF50;
            color: white;
            padding: 15px 20px;
            text-align: center;
        }
        header h1 {
            margin: 0;
        }
        .container {
            padding: 20px;
            max-width: 600px;
            margin: 30px auto;
            background: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin: 10px 0 5px;
            font-weight: bold;
        }
        input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
            font-size: 1em;
        }
        input[type="text"]:focus {
            border-color: #4CAF50;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
        }
        button:hover {
            background-color: #45a049;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }
        .message {
            text-align: center;
            padding: 10px;
            margin: 10px 0;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <header>
        <h1>Add Vehicle</h1>
    </header>
    <div class="container">

        <form action="" method="POST">
            <label for="Policyholder_ID">Policyholder ID</label>
            <input type="text" id="Policyholder_ID" name="Policyholder_ID" placeholder="Enter Policyholder ID">

            <label for="Vehicle_Registration_No">Vehicle Registration Number</label>
            <input type="text" id="Vehicle_Registration_No" name="Vehicle_Registration_No" placeholder="Enter Registration Number">

            <label for="Vehicle_Type">Vehicle Type</label>
            <input type="text" id="Vehicle_Type" name="Vehicle_Type" placeholder="Enter Vehicle Type">

            <button type="submit">Add Vehicle</button>
        </form>
        <?php if ($success_message): ?>
            <div class="message success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="message error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <div class="back-link">
            <a href="index.html">Back to Main Menu</a>
        </div>
    </div>
</body>
</html>
