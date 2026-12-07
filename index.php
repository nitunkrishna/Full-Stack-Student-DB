<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>STUDENT MANAGEMENT SYSTEM</h1>
        <div class="main-boxes">
            <form action="add.php" method="GET">
                <button type="submit">ADD STUDENT</button>
            </form>

            <form action="delete.php" method="GET">
                <button type="submit">DELETE STUDENT</button>
            </form>
        </div>
        <br><br>
        <div class="main-boxes">
            <form action="update.php" method="GET">
                <button type="submit">UPDATE STUDENT</button>
            </form>

            <form action="viewall.php" method="GET">
                <button type="submit">VIEW ALL STUDENTS</button>
            </form>
        </div>
    </div>
</body>

</html>