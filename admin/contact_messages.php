<?php
include("../config/db.php");
include("session.php"); // admin login check

/* ================= DELETE MESSAGE ================= */
if(isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM contact_messages WHERE id='$id'");

    header("Location: contact_messages.php?deleted=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }
        .page-header{
            background: linear-gradient(90deg,#1f4037,#99f2c8);
            color:#fff;
            padding:18px 24px;
            border-radius:14px;
            margin-bottom:25px;
        }
        .page-header h3{
            margin:0;
            font-weight:600;
        }
        .table-card{
            border-radius:14px;
        }
        .msg-box{
            max-width:420px;
            max-height:120px;
            overflow:auto;
            white-space:pre-line;
        }
        .table th,.table td{
            vertical-align:middle;
        }
    </style>
</head>
<body>

<div class="container-fluid px-4 mt-4">

<!-- ================= HEADER ================= -->
<div class="page-header d-flex justify-content-between align-items-center">
    <h3>Contact Messages</h3>
    <a href="dashboard.php" class="btn btn-light btn-sm">← Dashboard</a>
</div>

<?php if(isset($_GET['deleted'])){ ?>
<div class="alert alert-success alert-dismissible fade show">
    Message deleted successfully
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<!-- ================= TABLE ================= -->
<div class="card shadow table-card mb-4">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-striped align-middle text-center">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Message</th>
    <th>Date</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php
$query = "SELECT * FROM contact_messages ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= htmlspecialchars($row['name']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>

    <td class="text-start">
        <div class="msg-box">
            <?= nl2br(htmlspecialchars($row['message'])); ?>
        </div>
    </td>

    <td><?= date("d M Y, h:i A",strtotime($row['created_at'])); ?></td>

    <td>
        <a href="contact_messages.php?delete=<?= $row['id']; ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Are you sure you want to delete this message?');">
            Delete
        </a>
    </td>
</tr>
<?php
    }
}else{
    echo "<tr>
            <td colspan='6' class='text-center text-muted'>
                No contact messages found
            </td>
          </tr>";
}
?>
</tbody>

</table>
</div>

</div>
</div>

<!-- ================= FOOTER BUTTON ================= -->
<div class="text-center mb-5">
    <a href="dashboard.php" class="btn btn-outline-secondary">
        ← Back to Dashboard
    </a>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
