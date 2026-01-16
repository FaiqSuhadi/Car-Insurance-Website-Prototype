<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remove Vehicle Data</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }
        header {
            background-color: #FF5722;
            color: white;
            padding: 15px 20px;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-size: 2em;
        }
        .container {
            padding: 20px;
            max-width: 600px;
            margin: auto;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        form label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1em;
        }
        form button {
            padding: 10px 20px;
            background-color: #FF5722;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
        }
        form button:hover {
            background-color: #e64a19;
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
        <h1>Remove Vehicle Data</h1>
    </header>
    <div class="container">
        <form method="POST" action="Remove_Vehicle_Data.php">
            <label for="vehicleRegNo">Enter Vehicle Registration Number:</label>
            <input type="text" id="vehicleRegNo" name="vehicleRegNo" placeholder="Enter registration number" required>
            <button type="submit">Remove Vehicle</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $vehicleRegNo = $_POST['vehicleRegNo'];

            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "assign1_gp9";

            $conn = mysqli_connect($servername, $username, $password, $dbname);

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $stmt = $conn->prepare("DELETE FROM vehicle WHERE Vehicle_Registration_No = ?");
            $stmt->bind_param("s", $vehicleRegNo);

            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo "<p style='color: green;'>Vehicle with Registration Number '$vehicleRegNo' has been successfully removed.</p>";
                } else {
                    echo "<p style='color: red;'>No vehicle found with Registration Number '$vehicleRegNo'.</p>";
                }
            } else {
                echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
            }

            $stmt->close();
            $conn->close();
        }
        ?>
        <div class="back-link">
            <a href="VehicleList.php">Back to Vehicle Details</a>
        </div>
    </div>
</body>
</html>
