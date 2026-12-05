
<?php

session_start();

if (!isset($_SESSION['Username'])) {
    header("location:login.php");
    exit();
}
elseif (strtolower($_SESSION['UserType']) != 'admin') {
    header("location:login.php");
    exit();
}

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$db = "schoolproject";

$data = mysqli_connect($host, $user, $password, $db, 3307);

if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get admission details and course details
$sql = "SELECT
            a.id,
            a.name,
            a.email,
            a.phone,
            a.message,
            a.amount,
            a.payment_status,
            a.payment_id,
            c.course_name
        FROM admission a
        LEFT JOIN courses c
        ON a.course_id = c.id
        ORDER BY a.id DESC";

$result = mysqli_query($data, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($data));
}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Admin Admission Details</title>

<?php include 'admin_css.php'; ?>

<style>

.content {
    padding: 20px;
    overflow-x: auto;
}

h1 {
    text-align: center;
    margin-bottom: 25px;
}

table {
    border-collapse: collapse;
    width: 100%;
    min-width: 1000px;
    margin: 20px auto;
}

th {
    padding: 15px;
    font-size: 15px;
    background-color: #34495e;
    color: white;
    border: 1px solid #263746;
}

td {
    padding: 15px;
    background-color: skyblue;
    color: #333;
    border: 1px solid #263746;
    text-align: center;
}

tr:hover td {
    background-color: #b3e5fc;
}

.paid {
    background-color: #198754;
    color: white;
    padding: 7px 12px;
    border-radius: 5px;
}

.pending {
    background-color: #ffc107;
    color: black;
    padding: 7px 12px;
    border-radius: 5px;
}

.failed {
    background-color: #dc3545;
    color: white;
    padding: 7px 12px;
    border-radius: 5px;
}

.no-data {
    text-align: center;
    padding: 20px;
    font-size: 18px;
}

</style>

</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">

<h1>Applied For Admission</h1>

<table>

<tr>
    <th>Admission ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Message</th>
    <th>Course</th>
    <th>Course Fee</th>
    <th>Payment ID</th>
    <th>Payment Status</th>
</tr>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($info = mysqli_fetch_assoc($result)) {

        $status = $info['payment_status'] ?? 'Pending';

?>

<tr>

    <td>
        <?php echo htmlspecialchars($info['id']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($info['name']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($info['email']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($info['phone']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($info['message'] ?? ''); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($info['course_name'] ?? 'Not Selected'); ?>
    </td>

    <td>
        ₹<?php echo number_format((float)$info['amount'], 2); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($info['payment_id'] ?? 'Not Paid'); ?>
    </td>

    <td>

        <?php if ($status == 'Paid') { ?>

            <span class="paid">Paid</span>

        <?php } elseif ($status == 'Failed') { ?>

            <span class="failed">Failed</span>

        <?php } else { ?>

            <span class="pending">Pending</span>

        <?php } ?>

    </td>

</tr>

<?php
    }

} else {
?>

<tr>
    <td colspan="9" class="no-data">
        No Admission Records Found
    </td>
</tr>

<?php
}
?>

</table>

</div>

</body>
</html>
