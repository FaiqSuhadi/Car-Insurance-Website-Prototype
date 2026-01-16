<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "assign1_gp9";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT 
            Policy_Type, 
            COUNT(*) AS Policy_Count, 
            SUM(Price) AS Total_Price
        FROM policy
        GROUP BY Policy_Type
        ORDER BY Total_Price DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Sales by Policy Type</title>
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
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: rgb(2, 149, 0);
            color: white;
            position: sticky;
            top: 0;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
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
        <h1>Top Sales by Policy Type</h1>
    </header>
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Policy Type</th>
                    <th>Number of Policies</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$row['Policy_Type']}</td>
                                <td>{$row['Policy_Count']}</td>
                                <td>\$" . number_format($row['Total_Price'], 2) . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No data available</td></tr>";
                }

                mysqli_close($conn);
                ?>
            </tbody>
        </table>
        <div class="back-link">
            <a href="index.html">Back to Main Menu</a>
        </div>
    </div>
</body>
</html>
