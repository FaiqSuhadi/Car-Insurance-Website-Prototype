<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "assign1_gp9";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $policyholder_id = intval($_GET['id']);

    $sql = "SELECT Policyholder_Name FROM policyholder WHERE Policyholder_ID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $policyholder_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $policyholder_name = $row['Policyholder_Name'];

        if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
            $delete_sql = "DELETE FROM policy WHERE Policyholder_ID = ?";
            $delete_stmt = mysqli_prepare($conn, $delete_sql);
            mysqli_stmt_bind_param($delete_stmt, "i", $policyholder_id);

            if (mysqli_stmt_execute($delete_stmt)) {
                echo "<div style='color: green; text-align: center; margin-top: 20px;'>
                        Policies successfully deleted for policyholder <strong>{$policyholder_name}</strong>. 
                        <a href='policylist.php'>Go back to the policy list</a>.
                      </div>";
            } else {
                echo "<div style='color: red; text-align: center; margin-top: 20px;'>
                        Error deleting policies. Please try again. <a href='#' onclick='window.history.back();'>Go back</a>.
                      </div>";
            }
            
        } else {
            echo "<html lang='en'>
                    <head>
                        <meta charset='UTF-8'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                        <title>Confirm Deletion</title>
                        <style>
                            body {
                                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                background-color: #f4f4f9;
                                color: #333;
                                text-align: center;
                                padding: 50px;
                            }
                            button {
                                padding: 10px 20px;
                                border: none;
                                border-radius: 4px;
                                cursor: pointer;
                                font-size: 1em;
                                margin: 10px;
                            }
                            .confirm-button {
                                background-color: #FF5722;
                                color: white;
                            }
                            .cancel-button {
                                background-color: #4CAF50;
                                color: white;
                            }
                        </style>
                    </head>
                    <body>
                        <h1>Confirm Deletion</h1>
                        <p>Are you sure you want to delete all policies for policyholder <strong>{$policyholder_name}</strong>?</p>
                        <form method='post'>
                            <button type='submit' name='confirm' value='yes' class='confirm-button'>Yes, Delete</button>
                            <button type='button' onclick='window.history.back();' class='cancel-button'>Cancel</button>
                        </form>
                    </body>
                  </html>";
        }
    } else {
        echo "<script>alert('Policyholder not found.'); window.location.href='policylist.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='policylist.php';</script>";
}

mysqli_close($conn);
?>
