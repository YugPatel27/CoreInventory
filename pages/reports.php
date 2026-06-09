<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$data=mysqli_query($conn,"SELECT * FROM reports");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports</title>
<?php include __DIR__ . '/../components/favicon_off.php'; ?>
</head>
<body>
<h2>Reports</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Delivery ID</th>
<th>Report Name</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?php echo $row['report_id']; ?></td>
<td><?php echo $row['delivery_id']; ?></td>
<td><?php echo $row['report_name']; ?></td>
<td><?php echo $row['generated_at']; ?></td>
</tr>

<?php } ?>
</table>
</body>
</html>
