<?php
require 'common.php';
$title = 'Register';
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkForm();
        $form = $_POST;
        $form['name'] = trim($form['name'] ?? '');
        $form['email'] = trim($form['email'] ?? '');
        $form['phone'] = trim($form['phone'] ?? '');
        $form['password'] = $form['password'] ?? '';
        need($form['name'] !== '' && strlen($form['name']) <= 100, 'Enter a name of up to 100 characters.');
        need($form['phone'] !== '' && strlen($form['phone']) <= 30, 'Enter a phone number of up to 30 characters.');
        need(strlen($form['email']) <= 150, 'Email is too long.');
        need(filter_var($form['email'], FILTER_VALIDATE_EMAIL) && strlen($form['password']) >= 8, 'Valid email and password of at least 8 characters required.');
        $sql = 'INSERT INTO customer(name,email,phone,password)
               VALUES (?,?,?,?)';
        $stmt = $db->prepare($sql);
        $hashedPassword = password_hash($form['password'], PASSWORD_DEFAULT);
        $stmt->bind_param('ssss', $form['name'], $form['email'], $form['phone'], $hashedPassword);
        $stmt->execute();
        $message = 'Account created. Please log in.';
    }
} catch (Throwable $e) {
    if ($e instanceof mysqli_sql_exception && $e->getCode() === 1062) {
        $message = 'This email is already registered. Please log in or use another email.';
    } else {
        $message = errorMessage($e);
    }
}
require 'header.php';
startForm();
field('name', 'Name');
field('email', 'Email', 'email');
field('phone', 'Phone');
field('password', 'Password (8+ characters)', 'password');
endForm('Register');
require 'footer.php';
