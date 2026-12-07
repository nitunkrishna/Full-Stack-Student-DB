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

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $id = trim($_POST["ID"] ?? "");
    try {
        if ($id == "" || strlen($id) > 8)
        {
            throw new Exception("Please Enter Valid ID!");
        }
        $sql = "SELECT ID FROM student WHERE ID = :id";
        $check = oci_parse($conn, $sql);
        oci_bind_by_name($check, ":id", $id, 8);
        oci_execute($check);

        if (!oci_fetch($check)) {

            $message = "ID Not Found";
            $messageType = "error";
        }
        else
            {
            $sql = "
                BEGIN
                    delete_sp(:p_ID);
                END;
            ";
            $stid = oci_parse($conn, $sql);
            oci_bind_by_name($stid, ":p_ID", $id, 8);
            if (!oci_execute($stid, OCI_NO_AUTO_COMMIT))
            {
                $e = oci_error($stid);
                throw new Exception($e["message"]);
            }
            oci_commit($conn);
            $message = "Student Successfully Deleted";
            $messageType = "success";
            oci_free_statement($stid);
        }
        oci_free_statement($check);
    }
    catch (Exception $e) {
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
    <title>Delete Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>STUDENT MANAGEMENT SYSTEM</h1>
        <div class="form-box">
            <h2>DELETE STUDENT</h2>
            <?php if ($message != ""): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <label>ID</label>
                <input type="text" name="ID" maxlength="8" required>
                <button type="submit" class="action-btn">DELETE</button>
            </form>
            <a href="index.php">Back to Home</a>
        </div>
    </div>
</body>
</html>
<?php oci_close($conn); ?>