<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Policy List</title>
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
            cursor: pointer;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .back-link a {
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }
        .back-link {
           text-align: center;
           margin-top: 20px;
        }
        .search-box {
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-end;
        }
        .search-box input {
            padding: 10px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
            font-size: 1em;
        }
        .search-box input:focus {
            border-color: rgb(255, 8, 12);
        }
        .edit-button, .delete-button {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
        }
        .edit-button {
            background-color: #007BFF;
            color: white;
        }
        .delete-button {
            background-color: #FF5722;
            color: white;
        }
    </style>
</head>
<body>
    <header>
        <h1>Policy List</h1>
    </header>
    <div class="container">
        <div class="search-box">
            <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search for policy....">
        </div>
        <table id="policyTable">
            <thead>
                <tr>
                    <th><a href="?order=Policyholder_ID">Policyholder ID</a></th>
                    <th><a href="?order=Policy_Number">Policy_Number</a></th>
                    <th>Policy_Type</th>
                    <th>Coverage_Details</th>
                    <th>Price</th>
                    <th>Start_Date</th>
                    <th>End_Date</th>
                    <th>Edit/Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "assign1_gp9";

                $conn = mysqli_connect($servername, $username, $password, $dbname);
                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                $order = isset($_GET['order']) ? $_GET['order'] : 'Policyholder_ID';
                $allowedColumns = ['Policy_Number', 'Policy_Number'];
                if (!in_array($order, $allowedColumns)) {
                    $order = 'Policyholder_ID'; 
                }
                
                $sql = "SELECT Policyholder_ID, Policy_Number, Policy_Type, Coverage_Details,Price, Start_Date, End_Date
                        FROM policy
                        ORDER BY $order ASC";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$row['Policyholder_ID']}</td>
                                <td>{$row['Policy_Number']}</td>
                                <td>{$row['Policy_Type']}</td>
                                <td>{$row['Coverage_Details']}</td>
                                <td>{$row['Price']}</td>
                                <td>{$row['Start_Date']}</td>
                                <td>{$row['End_Date']}</td>
                                <td>
                                    <a href='Edit_PolicyList.php?id={$row['Policyholder_ID']}'><button class='edit-button'>Edit</button></a>
                                    <a href='Delete_Policy.php?id={$row['Policyholder_ID']}'><button class='delete-button'>Delete</button></a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No results found</td></tr>";
                }

                mysqli_close($conn);
                ?>
            </tbody>
        </table>
        <div style="text-align: center; margin-top: 20px;">
            <a href="Add_Policy_Data.php">
                <button style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1em;">
                Add New Policy
                </button>
            </a>
        </div>
        <div class="back-link">
            <a href="index.html">Back to Main Menu</a>
        </div>
    </div>

    <script>
        function searchTable() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const table = document.getElementById("policyholderTable");
            const rows = table.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) { 
                const cells = rows[i].getElementsByTagName("td");
                let rowContainsSearchText = false;

                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].textContent.toLowerCase().includes(input)) {
                        rowContainsSearchText = true;
                        break;
                    }
                }

                rows[i].style.display = rowContainsSearchText ? "" : "none";
            }
        }
    </script>
</body>
</html>
