<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$studentID    = trim($_POST['studentID']    ?? '');
$firstName    = trim($_POST['firstName']    ?? '');
$lastName     = trim($_POST['lastName']     ?? '');
$birthDate    = trim($_POST['birthDate']    ?? '') ?: null;
$email        = trim($_POST['email']        ?? '') ?: null;
$city         = trim($_POST['city']         ?? '') ?: null;
$courseName   = trim($_POST['courseName']   ?? '') ?: null;
$enrolledYear = trim($_POST['enrolledYear'] ?? '') ?: null;

$errors = [];
if ($studentID === '') $errors[] = 'Student ID missing.';
if ($firstName === '') $errors[] = 'First name is required.';
if ($lastName  === '') $errors[] = 'Last name is required.';
if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';

if (!empty($errors)) {
    header('Location: edit.php?id=' . urlencode($studentID) . '&err=1');
    exit;
}

$stmt = $conn->prepare(
    "UPDATE student
     SET firstName=?, lastName=?, birthDate=?, email=?, city=?, courseName=?, enrolledYear=?
     WHERE BINARY studentID=?"
);
$stmt->bind_param('ssssssss',
    $firstName, $lastName, $birthDate,
    $email, $city, $courseName, $enrolledYear,
    $studentID
);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: index.php?msg=updated');
} else {
    $err = $stmt->error;
    $stmt->close();
    header('Location: edit.php?id=' . urlencode($studentID) . '&err=db');
}
exit;
?>
