<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "assign1_gp9";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $policyholderID = $_POST['policyholderID'];
    $policyNumber = $_POST['policyNumber'];
    $policyType = $_POST['policyType'];
    $coverageDetails = $_POST['coverageDetails'];
    $price = $_POST['price'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];

    $checkpolicyholderSQL = "SELECT Policyholder_ID FROM policyholder WHERE Policyholder_ID = ?";
    $stmt = $conn->prepare($checkpolicyholderSQL);
    $stmt->bind_param("i", $policyholderID); 
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $insertPolicySQL = "INSERT INTO policy (Policyholder_ID, Policy_Number, Policy_Type, Coverage_Details, Price, Start_Date, End_Date) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)";
        $insertStmt = $conn->prepare($insertPolicySQL);
        $insertStmt->bind_param("isssdss", $policyholderID, $policyNumber, $policyType, $coverageDetails, $price, $startDate, $endDate);

        if ($insertStmt->execute()) {
            $message = "<p style='color: green; text-align: center;'>New policy added successfully!</p>";
        } else {
            $message = "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
        }
        $insertStmt->close();
    } else {
        $message = "<p style='color: red; text-align: center;'>Error: Policyholder ID does not exist.</p>";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-width, initial-scale=1.0">
    <title>Add Policy</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #4CAF50;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin: 10px 0 5px;
        }
        input, select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1em;
        }
        button {
            margin-top: 20px;
            padding: 10px;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Policy</h1>
        <?php if (isset($message)) echo $message; ?>
        <form method="POST" action="">
            <label for="policyholderID">Policyholder ID:</label>
            <input type="text" id="policyholderID" name="policyholderID" required>

            <label for="policyNumber">Policy Number:</label>
            <input type="text" id="policyNumber" name="policyNumber" required>

            <label for="policyType">Policy Type:</label>
            <select id="policyType" name="policyType" required>
            <option value="" disabled selected>Select a policy type</option>
            <option value="Comprehensive">Comprehensive</option>
            <option value="Third-Party">Third-Party</option>
        </select>

            <label for="coverageDetails">Coverage Details:</label>
            <input type="text" id="coverageDetails" name="coverageDetails" required>

            <label for="price">Price:</label>
            <input type="number" id="price" name="price" required>

            <label for="startDate">Start Date:</label>
            <input type="date" id="startDate" name="startDate" required>

            <label for="endDate">End Date:</label>
            <input type="date" id="endDate" name="endDate" required>

         <button type="submit">Add Policy</button>
        </form>

        <div class="back-link">
            <a href="policylist.php">Back to Main Menu</a>
        </div>
    </div>
</body>
</html>
