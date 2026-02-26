<?php
require_once 'config.php';

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

// Check record exists (exact / case-sensitive match)
$chk = $conn->prepare("SELECT studentID FROM student WHERE BINARY studentID = ?");
$chk->bind_param('s', $id);
$chk->execute();
$chkRes = $chk->get_result();

if ($chkRes->num_rows === 0) {
    $chk->close();
    header('Location: index.php');
    exit;
}
$chk->close();

// Perform delete
$stmt = $conn->prepare("DELETE FROM student WHERE BINARY studentID = ?");
$stmt->bind_param('s', $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    $stmt->close();
    header('Location: index.php?msg=deleted');
    exit;
} else {
    $dbErr = $stmt->error;
    $stmt->close();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Delete Error — StudentDB</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <nav>
        <a href="index.php" class="nav-brand">
            <div class="nav-logo">S</div>
            <span class="nav-title">Student<span>DB</span></span>
        </a>
        <div class="nav-links"><a href="index.php">All Students</a></div>
    </nav>
    <div class="container">
        <div class="page-header">
            <div class="eyebrow">// error</div>
            <h1>Delete Failed</h1>
        </div>
        <div class="alert alert-error">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                Could not delete student ID: <strong><?= htmlspecialchars($id) ?></strong><br>
                <?= $dbErr ? 'DB Error: ' . htmlspecialchars($dbErr) : 'The record may have already been deleted or a database constraint is preventing deletion.' ?>
            </div>
        </div>
        <a href="index.php" class="btn btn-secondary" style="margin-top:1rem;">← Back to Students</a>
    </div>
    </body>
    </html>
    <?php
}
?>
