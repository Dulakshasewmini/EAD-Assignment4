<?php
require_once 'config.php';

$id = trim($_GET['id'] ?? '');
if ($id === '') { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM student WHERE BINARY studentID = ?");
$stmt->bind_param('s', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) { header('Location: index.php'); exit; }

$years = range(date('Y'), 2000);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit <?= htmlspecialchars($student['firstName']) ?> — StudentDB</title>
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
        <a href="add.php">+ Add Student</a>
    </div>
</nav>

<div class="container">

    <div class="page-header">
        <div class="eyebrow"> update record</div>
        <h1>Edit Student</h1>
        <p>Modify the fields below and save to update the record.</p>
    </div>

    <div class="id-strip">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0112 0v2"/>
        </svg>
        Editing: <strong><?= htmlspecialchars($student['firstName'].' '.$student['lastName']) ?></strong>
        &nbsp;·&nbsp; ID: <strong><?= htmlspecialchars($student['studentID']) ?></strong>
    </div>

    <div class="form-card">
        <div class="card-header">
            <h2> student details</h2>
            <span style="font-size:0.7rem;color:var(--muted);"><span style="color:#f87171">*</span> required fields</span>
        </div>

        <form method="POST" action="update.php" autocomplete="off">
            <input type="hidden" name="studentID" value="<?= htmlspecialchars($student['studentID']) ?>">
            <div class="form-body">
                <div class="form-grid">

                    <!-- Student ID — locked, cannot change -->
                    <div class="form-group full">
                        <label>Student ID</label>
                        <div class="locked-field" style="max-width:280px;">
                            <svg width="14" height="14" fill="none" stroke="var(--blue-bright)" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                            <span class="lname"><?= htmlspecialchars($student['studentID']) ?></span>
                            <span class="ltag">(cannot change)</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>First Name <span class="req">*</span></label>
                        <input type="text" name="firstName"
                               value="<?= htmlspecialchars($student['firstName']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Last Name <span class="req">*</span></label>
                        <input type="text" name="lastName"
                               value="<?= htmlspecialchars($student['lastName']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email"
                               placeholder="student@example.com"
                               value="<?= htmlspecialchars($student['email'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Birth Date</label>
                        <input type="text" name="birthDate"
                               placeholder="YYYY-MM-DD"
                               value="<?= htmlspecialchars($student['birthDate'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city"
                               placeholder="e.g. Colombo"
                               value="<?= htmlspecialchars($student['city'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Course Name</label>
                        <input type="text" name="courseName"
                               placeholder="e.g. Computer Science"
                               value="<?= htmlspecialchars($student['courseName'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Enrolled Year</label>
                        <select name="enrolledYear">
                            <option value="">— Select Year —</option>
                            <?php foreach ($years as $y): ?>
                            <option value="<?= $y ?>"
                                <?= ($student['enrolledYear'] == $y) ? 'selected' : '' ?>>
                                <?= $y ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Created By — locked, display only -->
                    <div class="form-group full">
                        <label>Created By</label>
                        <div class="locked-field" style="max-width:260px;">
                            <svg width="14" height="14" fill="none" stroke="var(--blue-bright)" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0112 0v2"/>
                            </svg>
                            <span class="lname"><?= htmlspecialchars($student['createdBy']) ?></span>
                            <span class="ltag">(locked)</span>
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
                    Update Student
                </button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

</div>
</body>
</html>
