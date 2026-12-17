<?php
require 'common.php';
$title = 'Payment';
try {
    need($staff, 'Staff login required.');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkForm();
        $form = $_POST;
        $db->begin_transaction();
        $sql = 'SELECT *
               FROM reservation
               WHERE id=? FOR UPDATE';
        $stmt = $db->prepare($sql);
        $stmt->bind_param('i', $form['reservation']);
        $stmt->execute();
        $result = $stmt->get_result();
        $reservation = $result->fetch_assoc();
        need($reservation, 'Reservation not found.');
        need($reservation['status'] === 'Completed', 'Complete the rental first.');
        $sql = 'INSERT INTO payment(reservation_id,amount,paid_on)
               SELECT id,GREATEST(1,DATEDIFF(return_date,pickup_date))*rate,CURDATE()
               FROM reservation
               WHERE id=?';
        $stmt = $db->prepare($sql);
        $stmt->bind_param('i', $reservation['id']);
        $stmt->execute();
        $db->commit();
        $message = 'Operation completed.';
    }
} catch (Throwable $e) {
    $db->rollback();
    $message = errorMessage($e);
}
require 'header.php';
if ($staff) {
    startForm();
    field('reservation', 'Reservation ID', 'number');
    endForm('Payment');
    $sql = 'SELECT * FROM reservation';
    $result = $db->query($sql);
    $data = $result->fetch_all(MYSQLI_ASSOC);
    table($data);
}
require 'footer.php';
