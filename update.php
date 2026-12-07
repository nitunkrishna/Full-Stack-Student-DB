<?php
$username = "YOUR_USERNAME";
$password = "YOUR_DB_PASSWORD";
$connection_string = "localhost:1521/FREEPDB1";

$conn = oci_connect($username, $password, $connection_string, "AL32UTF8");

if (!$conn) {
    die("Database Connection Failed!");
}

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST["ID"] ?? "");
    $name = trim($_POST["Name"] ?? "");
    $gender = $_POST["Gender"] ?? "";
    $country = $_POST["Country"] ?? "";
    $dept = $_POST["Dept"] ?? "";
    $cgpa = $_POST["CGPA"] ?? "";
    try {
        if (
            $id == "" ||
            $name == "" ||
            $country == "" ||
            !in_array($gender, ["M", "F"], true) ||
            !in_array($dept, ["CSE", "ICT", "TE", "ME"], true) ||
            !is_numeric($cgpa) ||
            !in_array($country, ["BD", "IN", "SL", "PAK"], true) ||
            $cgpa < 0 ||
            $cgpa > 4 ||
            strlen($id) > 8 ||
            strlen($name) > 50
        ) {
            throw new Exception("Invalid Information!");
        }

        $sql = "SELECT ID FROM student WHERE ID = :id";
        $check = oci_parse($conn, $sql);
        oci_bind_by_name($check, ":id", $id, 8);
        oci_execute($check);

        if (!oci_fetch($check)) {
            $message = "ID Not Found";
            $messageType = "error";
        } else {
            $sql = "
                BEGIN
                    update_sp(:p_ID, :p_Name, :p_Gender, :p_Country, :p_Dept, :p_CGPA);
                END;
            ";
            $stid = oci_parse($conn, $sql);
            oci_bind_by_name($stid, ":p_ID", $id, 8);
            oci_bind_by_name($stid, ":p_Name", $name, 50);
            oci_bind_by_name($stid, ":p_Gender", $gender, 2);
            oci_bind_by_name($stid, ":p_Country", $country, 50);
            oci_bind_by_name($stid, ":p_Dept", $dept, 5);
            oci_bind_by_name($stid, ":p_CGPA", $cgpa);
            if (!oci_execute($stid, OCI_NO_AUTO_COMMIT)) {
                $e = oci_error($stid);
                throw new Exception($e["message"]);
            }
            oci_commit($conn);
            $message = "Student Successfully Updated";
            $messageType = "success";
            oci_free_statement($stid);
        }
        oci_free_statement($check);
    } catch (Exception $e) {
        oci_rollback($conn);
        $message = $e->getMessage();
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>STUDENT MANAGEMENT SYSTEM</h1>
        <div class="form-box">
            <h2>UPDATE STUDENT</h2>
            <?php if ($message != ""): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <label>ID</label>
                <input type="text" name="ID" maxlength="8" required>
                <label>Name</label>
                <input type="text" name="Name" maxlength="50" required>
                <label>Gender</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="Gender" value="M" required> Male </label>

                    <label>
                        <input type="radio" name="Gender" value="F"> Female </label>
                </div>
                <label>Country</label>
                <select name="Country" required>
                    <option value="">Select Country</option>
                    <option value="BD">Bangladesh</option>
                    <option value="IN">India</option>
                    <option value="SL">Sri-Lanka</option>
                    <option value="PAK">Pakistan</option>
                </select>

                <label>Department</label>
                <select name="Dept" required>
                    <option value="">Select Department</option>
                    <option value="CSE">Computer Science and Engineering</option>
                    <option value="ICT">Information and Communication Technology</option>
                    <option value="TE">Textile Engineering</option>
                    <option value="ME">Mechanical Engineering</option>
                </select>
                <label>CGPA</label>
                <input type="number" name="CGPA"
                    step="0.01" min="0" max="4" required>
                <button type="submit" class="action-btn">UPDATE</button>
            </form>
            <a href="index.php">Back to Home</a>
        </div>
    </div>
</body>

</html>
<?php oci_close($conn); ?>