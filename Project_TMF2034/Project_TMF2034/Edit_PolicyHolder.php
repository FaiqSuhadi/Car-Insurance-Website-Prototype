<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "assign1_gp9";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$policyholder_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($policyholder_id === null) {
    echo "No policyholder ID provided.";
    exit();
}

$sql = "SELECT Policyholder_ID, Policyholder_Name, Policyholder_Address, Contact_Details, Date_of_Birth, Driving_License_No 
        FROM policyholder WHERE Policyholder_ID = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $policyholder_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$policyholder = mysqli_fetch_assoc($result);

if (!$policyholder) {
    echo "Policyholder not found.";
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['Policyholder_Name'];
    $address = $_POST['Policyholder_Address'];
    $contact = $_POST['Contact_Details'];
    $dob = $_POST['Date_of_Birth'];
    $license = $_POST['Driving_License_No'];

    $update_sql = "UPDATE policyholder SET 
                        Policyholder_Name = ?, 
                        Policyholder_Address = ?, 
                        Contact_Details = ?, 
                        Date_of_Birth = ?, 
                        Driving_License_No = ? 
                   WHERE Policyholder_ID = ?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "sssssi", $name, $address, $contact, $dob, $license, $policyholder_id);

    if (mysqli_stmt_execute($update_stmt)) {
        $message = "<p style='color: green;'>Policyholder details updated successfully.</p>";
    } else {
        $message = "<p style='color: red;'>Error updating policyholder details.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Policyholder</title>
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
        }
        .container {
            text-align: center;
            padding: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 400px;
            margin: 0 auto;
        }
        input, textarea {
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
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
        <h1>Edit Policyholder Details</h1>
    </header>

        <form action="Edit_PolicyHolder.php?id=<?php echo $policyholder_id; ?>" method="POST">
            <label for="Policyholder_Name">Policyholder Name:</label>
            <input type="text" name="Policyholder_Name" id="Policyholder_Name" value="<?php echo htmlspecialchars($policyholder['Policyholder_Name']); ?>" required>

            <label for="Policyholder_Address">Address:</label>
            <textarea name="Policyholder_Address" id="Policyholder_Address" rows="3" required><?php echo htmlspecialchars($policyholder['Policyholder_Address']); ?></textarea>

            <label for="Contact_Details">Contact Details:</label>
            <input type="text" name="Contact_Details" id="Contact_Details" value="<?php echo htmlspecialchars($policyholder['Contact_Details']); ?>" required>

            <label for="Date_of_Birth">Date of Birth:</label>
            <input type="date" name="Date_of_Birth" id="Date_of_Birth" value="<?php echo $policyholder['Date_of_Birth']; ?>" required>

            <label for="Driving_License_No">Driving License No:</label>
            <input type="text" name="Driving_License_No" id="Driving_License_No" value="<?php echo htmlspecialchars($policyholder['Driving_License_No']); ?>" required>

            <button type="submit">Update Details</button>
        </form>
    <div class="container">
        <?php echo $message; ?>
        <div class="back-link">
            <a href="policyholderlist.php">Back to Policyholder List</a>
        </div>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>
