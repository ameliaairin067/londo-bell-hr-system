<?php
include "config/database.php";

$totalQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM employees");
$totalData = mysqli_fetch_assoc($totalQuery);
$totalEmployees = $totalData['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Londo Bell HR System</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: 'Poppins', sans-serif;
}

.navbar-brand {
    font-weight: 600;
}

.card-modern {
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.btn-primary {
    border-radius: 10px;
    font-weight: 500;
}

.table thead {
    background: #212529;
    color: white;
}

.badge-soft {
    background: #eef2ff;
    color: #4f46e5;
    padding: 6px 10px;
    border-radius: 8px;
}

.empty-state {
    padding: 40px;
    color: #6c757d;
}
</style>
</head>

<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
        <span class="navbar-brand">🚀 Londo Bell HR System</span>
    </div>
</nav>

<div class="container py-5">

    <!-- ✅ HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Employee Management</h3>
            <small class="text-muted">Manage your team efficiently</small>
        </div>

        <a href="create.php" class="btn btn-primary px-4">
            + Add Employee
        </a>
    </div>
    <div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-modern p-3">
            <small class="text-muted">Total Employees</small>
            <h3 class="fw-bold mb-0"><?= $totalEmployees ?></h3>
        </div>
    </div>
</div>

    <!-- ✅ CARD -->
    <div class="card card-modern p-4">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Name</th>
                        <th width="80">Age</th>
                        <th>Address</th>
                        <th width="150">Phone</th>
                        <th width="160" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $no = 1;
                $result = mysqli_query($conn, "SELECT * FROM employees");

                if (mysqli_num_rows($result) == 0) {
                    echo "<tr><td colspan='6' class='text-center empty-state'>
                            <h6 class='mb-1'>No employees yet</h6>
                            <small>Click \"Add Employee\" to create one</small>
                          </td></tr>";
                } else {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td class="fw-semibold"><?= $row['name'] ?></td>
                    <td><span class="badge-soft"><?= $row['age'] ?> yrs</span></td>
                    <td><?= $row['address'] ?></td>
                    <td><?= $row['phone'] ?></td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $row['id'] ?>"
                           class="btn btn-warning btn-sm me-1">
                           Edit
                        </a>

                        <a href="delete.php?id=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this employee?')">
                           Delete
                        </a>
                    </td>
                </tr>

                <?php }} ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>