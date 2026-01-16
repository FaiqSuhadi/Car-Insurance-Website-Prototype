<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Policyholder</title>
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
            font-size: 2em;
            letter-spacing: 1px;
        }
        .container {
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        form label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        form input, form button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        form button {
            background-color: #4CAF50;
            color: white;
            font-size: 1em;
            cursor: pointer;
        }
        form button:hover {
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
    </style>
</head>
<body>
    <header>
        <h1>Add New Policyholder</h1>
    </header>
    <div class="container">
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "assign1_gp9";

            $conn = mysqli_connect($servername, $username, $password, $dbname);
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $id = $_POST['policyholder_id'];
            $name = $_POST['policyholder_name'];
            $address = $_POST['policyholder_address'];
            $contact = $_POST['contact_details'];
            $dob = $_POST['date_of_birth'];
            $license = $_POST['driving_license_no'];

            $sql = "INSERT INTO policyholder (Policyholder_ID, Policyholder_Name, Policyholder_Address, Contact_Details, Date_of_Birth, Driving_License_No) 
                    VALUES ('$id', '$name', '$address', '$contact', '$dob', '$license')";

            if (mysqli_query($conn, $sql)) {
                echo "<p style='color: green;text-align: center;'>New policyholder added successfully!</p>";
            } else {
                echo "<p style='color: red;text-align: center;'>Error: " . mysqli_error($conn) . "</p>";
            }

            mysqli_close($conn);
        }
        ?>

        <form method="POST" action="Add_PolicyHolder_Data.php">
            <label for="policyholder_id">Policyholder ID</label>
            <input type="text" id="policyholder_id" name="policyholder_id" required>

            <label for="policyholder_name">Policyholder Name</label>
            <input type="text" id="policyholder_name" name="policyholder_name" required>

            <label for="policyholder_address">Address</label>
            <input type="text" id="policyholder_address" name="policyholder_address" required>

            <label for="contact_details">Contact Details</label>
            <input type="text" id="contact_details" name="contact_details" required>

            <label for="date_of_birth">Date of Birth</label>
            <input type="date" id="date_of_birth" name="date_of_birth" required>

            <label for="driving_license_no">Driving License No</label>
            <input type="text" id="driving_license_no" name="driving_license_no" required>

            <button type="submit">Add Policyholder</button>
        </form>
        <div class="back-link">
            <a href="policyholderlist.php">Back to PolicyHolder List </a>
        </div>
    </div>
</body>
</html>
