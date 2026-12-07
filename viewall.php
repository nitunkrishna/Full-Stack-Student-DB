<?php
$username = "YOUR_USERNAME";
$password = "YOUR_DB_PASSWORD";
$connection_string = "localhost:1521/FREEPDB1";

$conn = oci_connect($username, $password, $connection_string, "AL32UTF8");

if (!$conn) {
    die("Database Connection Failed!");
}

$sql = "
    SELECT ID, Name, Gender, Country, Dept, CGPA
    FROM student
    ORDER BY ID
";

$stid = oci_parse($conn, $sql);
if (!oci_execute($stid)) {
    $e = oci_error($stid);
    die("Query Failed: " . htmlspecialchars($e["message"]));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View All Students</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>STUDENT MANAGEMENT SYSTEM</h1>
        <div class="form-box-view">
            <h2 style="text-align: center;">ALL STUDENTS</h2>
            <table class="student-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Country</th>
                        <th>Department</th>
                        <th>CGPA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 0;
                    while ($row = oci_fetch_assoc($stid)) {
                        $count++;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["ID"]); ?></td>
                            <td><?php echo htmlspecialchars($row["NAME"]); ?></td>
                            <td><?php echo htmlspecialchars($row["GENDER"]); ?></td>
                            <td>
                                <?php
                                $countries = [
                                    "BD" => "Bangladesh",
                                    "IN" => "India",
                                    "SL" => "Sri-Lanka",
                                    "PAK" => "Pakistan"
                                ];
                                echo htmlspecialchars($countries[$row["COUNTRY"]] ?? $row["COUNTRY"]);
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($row["DEPT"]); ?></td>
                            <td><?php echo htmlspecialchars($row["CGPA"]); ?></td>
                        </tr>
                    <?php } ?>
                    <?php if ($count == 0): ?>
                        <tr>
                            <td colspan="6">No Student Found!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <br>
            <a href="index.php">Back to Home</a>
        </div>
    </div>
</body>

</html>
<?php
oci_free_statement($stid);
oci_close($conn);
?>