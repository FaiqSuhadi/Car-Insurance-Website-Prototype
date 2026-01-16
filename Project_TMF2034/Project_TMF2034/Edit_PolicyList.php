<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "assign1_gp9";

$message = "";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "SELECT * FROM policy WHERE Policyholder_ID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $policyholderID = $row['Policyholder_ID'];
        $policyNumber = $row['Policy_Number'];
        $policyType = $row['Policy_Type'];
        $coverageDetails = $row['Coverage_Details'];
        $price = $row['Price'];
        $startDate = $row['Start_Date'];
        $endDate = $row['End_Date'];
    } else {
        echo "Policy not found!";
        exit();
    }
} else {
    echo "No ID provided!";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $policyNumber = $_POST['Policy_Number'];
    $policyType = $_POST['Policy_Type'];
    $coverageDetails = $_POST['Coverage_Details'];
    $price = $_POST['Price'];
    $startDate = $_POST['Start_Date'];
    $endDate = $_POST['End_Date'];

    $updateSql = "UPDATE policy SET Policy_Number = ?, Policy_Type = ?, Coverage_Details = ?, Price = ?, Start_Date = ?, End_Date = ? WHERE Policyholder_ID = ?";
    $updateStmt = mysqli_prepare($conn, $updateSql);
    mysqli_stmt_bind_param($updateStmt, "ssssssi", $policyNumber, $policyType, $coverageDetails, $price, $startDate, $endDate, $policyholderID);

    if (mysqli_stmt_execute($updateStmt)) {
        $message = "Policy updated successfully!";
    } else {
        $message = "Error updating policy: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Policy</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            padding: 20px;
        }
        h1 {
            text-align: center;
            font-size: 2em;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        form {
            max-width: 400px;
            max-height: 495px;
            margin: auto;
            background: #fff;
            padding: 50px;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        .button-container {
            text-align: center;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            text-align: center;
            font-size: 1em;
            margin-bottom: 10px;
            color: green;
        }
        .error {
            color: red;
        }
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
        }
        .back-link a {
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Edit Policy</h1>
    <form method="POST" action="">
        <label for="Policy_Number">Policy Number:</label>
        <input type="text" id="Policy_Number" name="Policy_Number" value="<?php echo htmlspecialchars($policyNumber); ?>" required>

        <label for="Policy_Type">Policy Type:</label>
        <input type="text" id="Policy_Type" name="Policy_Type" value="<?php echo htmlspecialchars($policyType); ?>" required>

        <label for="Coverage_Details">Coverage Details:</label>
        <input type="text" id="Coverage_Details" name="Coverage_Details" value="<?php echo htmlspecialchars($coverageDetails); ?>" required>

        <label for="Price">Price:</label>
        <input type="number" id="Price" name="Price" value="<?php echo htmlspecialchars($price); ?>" required>

        <label for="Start_Date">Start Date:</label>
        <input type="date" id="Start_Date" name="Start_Date" value="<?php echo htmlspecialchars($startDate); ?>" required>

        <label for="End_Date">End Date:</label>
        <input type="date" id="End_Date" name="End_Date" value="<?php echo htmlspecialchars($endDate); ?>" required>

        <div class="button-container">
            <button type="submit">Save Changes</button>
        </div>
    </form>
    <?php if ($message): ?>
        <div class="message <?php echo (strpos($message, 'Error') !== false) ? 'error' : ''; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <div class="back-link">
        <a href="policylist.php">Back to Policy List</a>
    </div>
</body>
</html>
