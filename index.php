<?php
require 'common.php';
$title = 'Home';
require 'header.php';
?>
<div class="menu">
<?php if ($staff) { ?>
    <a href="cars.php">Register car</a>
    <a href="status.php">Update status</a>
    <a href="pickup.php">Pick up</a>
    <a href="return.php">Return</a>
    <a href="payment.php">Record payment</a>
    <a href="reports.php">Reports</a>
<?php } elseif ($customer) { ?>
    <a href="search.php">Search cars</a>
    <a href="reserve.php">Reserve car</a>
<?php } else { ?>
    <a href="register.php">Create account</a>
    <a href="login.php">Customer login</a>
    <a href="staff.php">Staff login</a>
<?php } ?>
</div>
<?php
if ($customer) {
    $sql = 'SELECT r.id,r.start_date,r.end_date,r.status,c.model,c.plate
            FROM reservation r JOIN car c ON r.car_id=c.id WHERE customer_id=?';
    $stmt = $db->prepare($sql);
    $stmt->bind_param('i', $customer);
    $stmt->execute();
    $result = $stmt->get_result();
    table($result->fetch_all(MYSQLI_ASSOC));
}
require 'footer.php';
