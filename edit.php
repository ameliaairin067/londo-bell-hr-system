<?php
include "config/database.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM employees WHERE id=$id");
$row = mysqli_fetch_assoc($data);

$error = "";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    // VALIDATION
    if (strlen($name) < 5 || strlen($name) > 20) {
        $error = "Name must be 5-20 characters.";
    } elseif ($age <= 20) {
        $error = "Age must be greater than 20.";
    } elseif (strlen($address) < 10 || strlen($address) > 40) {
        $error = "Address must be 10-40 characters.";
    } elseif (!preg_match('/^08[0-9]{7,10}$/', $phone)) {
        $error = "Phone must start with 08 and be 9-12 digits.";
    } else {
        mysqli_query($conn, "UPDATE employees SET
            name='$name',
            age='$age',
            address='$address',
            phone='$phone'
            WHERE id=$id");

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3>Edit Employee</h3>

        <?php if ($error) { ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?= $row['name'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Age</label>
                <input type="number" name="age" class="form-control" value="<?= $row['age'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Address</label>
                <input type="text" name="address" class="form-control" value="<?= $row['address'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= $row['phone'] ?>" required>
            </div>

            <button type="submit" name="submit" class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

</body>
</html>