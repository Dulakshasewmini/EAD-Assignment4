<?php
require_once 'config.php';

// createdBy is always fixed to this name
$createdBy = 'Dulaksha';
$errors    = [];
$years     = range(date('Y'), 2000);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentID    = trim($_POST['studentID']    ?? '');
    $firstName    = trim($_POST['firstName']    ?? '');
    $lastName     = trim($_POST['lastName']     ?? '');
    $birthDate    = trim($_POST['birthDate']    ?? '') ?: null;
    $email        = trim($_POST['email']        ?? '') ?: null;
    $city         = trim($_POST['city']         ?? '') ?: null;
    $courseName   = trim($_POST['courseName']   ?? '') ?: null;
    $enrolledYear = trim($_POST['enrolledYear'] ?? '') ?: null;

    // Validate
    if ($studentID === '')  $errors[] = 'Student ID is required.';
    if ($firstName === '')  $errors[] = 'First name is required.';
    if ($lastName  === '')  $errors[] = 'Last name is required.';
    if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';

    // Check for duplicate Student ID (exact / case-sensitive)
    if ($studentID !== '') {
        $chk = $conn->prepare("SELECT studentID FROM student WHERE BINARY studentID = ?");
        $chk->bind_param('s', $studentID);
        $chk->execute();
        $chkRes = $chk->get_result();
        if ($chkRes->num_rows > 0) {
            $errors[] = "Student ID \"$studentID\" already exists. Please use a different ID.";
        }
        $chk->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO student (studentID, firstName, lastName, birthDate, email, city, courseName, enrolledYear, createdBy)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssssssss',
            $studentID, $firstName, $lastName,
            $birthDate, $email, $city,
            $courseName, $enrolledYear, $createdBy
        );
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php?msg=added');
            exit;
        } else {
            $errors[] = 'Database error: ' . $stmt->error;
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Student — StudentDB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php" class="nav-brand">
        <div class="nav-logo">S</div>
        <span class="nav-title">Student<span>DB</span></span>
    </a>
    <div class="nav-links">
        <a href="index.php">All Students</a>
        <a href="add.php" class="active">+ Add Student</a>
    </div>
</nav>

<div class="container">

    <div class="page-header">
        <div class="eyebrow"> create record</div>
        <h1>Add New Student</h1>
        <p>Fill in the details below to create a new student record.</p>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <div class="card-header">
            <h2> student details</h2>
            <span style="font-size:0.7rem;color:var(--muted);"><span style="color:#f87171">*</span> required fields</span>
        </div>

        <form method="POST" action="add.php" autocomplete="off">
            <div class="form-body">
                <div class="form-grid">

                    <!-- STUDENT ID — manual, alphanumeric, full width -->
                    <div class="form-group full">
                        <label>Student ID <span class="req">*</span></label>
                        <input type="text"
                               name="studentID"
                               placeholder="e.g. BSIT2024001, IT-101, 2025/CS/01"
                               value="<?= htmlspecialchars($_POST['studentID'] ?? '') ?>"
                               required
                               style="max-width:360px;">
                        <span class="input-hint">Accepts letters, numbers and special characters. Must be unique.</span>
                    </div>

                    <!-- FIRST NAME -->
                    <div class="form-group">
                        <label>First Name <span class="req">*</span></label>
                        <input type="text" name="firstName"
                               placeholder="e.g. Kasun"
                               value="<?= htmlspecialchars($_POST['firstName'] ?? '') ?>"
                               required>
                    </div>

                    <!-- LAST NAME -->
                    <div class="form-group">
                        <label>Last Name <span class="req">*</span></label>
                        <input type="text" name="lastName"
                               placeholder="e.g. Perera"
                               value="<?= htmlspecialchars($_POST['lastName'] ?? '') ?>"
                               required>
                    </div>

                    <!-- EMAIL -->
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email"
                               placeholder="student@example.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>

                    <!-- BIRTH DATE -->
                    <div class="form-group">
                        <label>Birth Date</label>
                        <input type="text" name="birthDate"
                               placeholder="YYYY-MM-DD"
                               value="<?= htmlspecialchars($_POST['birthDate'] ?? '') ?>">
                    </div>

                    <!-- CITY -->
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city"
                               placeholder="e.g. Colombo"
                               value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                    </div>

                    <!-- COURSE NAME -->
                    <div class="form-group">
                        <label>Course Name</label>
                        <input type="text" name="courseName"
                               placeholder="e.g. Computer Science"
                               value="<?= htmlspecialchars($_POST['courseName'] ?? '') ?>">
                    </div>

                    <!-- ENROLLED YEAR -->
                    <div class="form-group">
                        <label>Enrolled Year</label>
                        <select name="enrolledYear">
                            <option value="">— Select Year —</option>
                            <?php foreach ($years as $y): ?>
                            <option value="<?= $y ?>"
                                <?= (($_POST['enrolledYear'] ?? '') == $y) ? 'selected' : '' ?>>
                                <?= $y ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- CREATED BY — auto-filled, read-only display -->
                    <div class="form-group full">
                        <label>Created By</label>
                        <div class="locked-field" style="max-width:260px;">
                            <svg width="14" height="14" fill="none" stroke="var(--blue-bright)" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0112 0v2"/>
                            </svg>
                            <span class="lname"><?= htmlspecialchars($createdBy) ?></span>
                            <span class="ltag">(auto-set)</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Save Student
                </button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

</div>
</body>
</html>
