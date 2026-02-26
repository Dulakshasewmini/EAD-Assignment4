<?php
require_once 'config.php';

$students = $conn->query("SELECT * FROM student ORDER BY studentID ASC");
$total    = $conn->query("SELECT COUNT(*) AS c FROM student")->fetch_assoc()['c'];
$courses  = $conn->query("SELECT COUNT(DISTINCT courseName) AS c FROM student WHERE courseName IS NOT NULL AND courseName != ''")->fetch_assoc()['c'];
$cities   = $conn->query("SELECT COUNT(DISTINCT city) AS c FROM student WHERE city IS NOT NULL AND city != ''")->fetch_assoc()['c'];

$msgMap = [
    'added'   => ['success', '✓ New student record added successfully.'],
    'updated' => ['success', '✓ Student record updated successfully.'],
    'deleted' => ['success', '✓ Student record deleted successfully.'],
];
$alert = (isset($_GET['msg']) && isset($msgMap[$_GET['msg']])) ? $msgMap[$_GET['msg']] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students — StudentDB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php" class="nav-brand">
        <div class="nav-logo">S</div>
        <span class="nav-title">Student<span>DB</span></span>
    </a>
    <div class="nav-links">
        <a href="index.php" class="active">All Students</a>
        <a href="add.php">+ Add Student</a>
    </div>
</nav>

<div class="container">

    <div class="page-header">
        <div class="eyebrow"> student management system</div>
        <h1>Student Records</h1>
        
    </div>

    <?php if ($alert): ?>
    <div class="alert alert-<?= $alert[0] ?>">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <?= $alert[0]==='success' ? '<polyline points="20 6 9 17 4 12"/>' : '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>' ?>
        </svg>
        <?= htmlspecialchars($alert[1]) ?>
    </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="stat-label">Total Students</div>
            <div class="stat-value"><span><?= $total ?></span></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Courses</div>
            <div class="stat-value"><span><?= $courses ?></span></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Cities</div>
            <div class="stat-value"><span><?= $cities ?></span></div>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-header">
            <h2> student table</h2>
            <a href="add.php" class="btn btn-primary">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Add Student
            </a>
        </div>
        <div class="table-wrap">
            <?php if ($students && $students->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Birth Date</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge badge-id"><?= htmlspecialchars($row['studentID']) ?></span></td>
                        <td class="name-cell"><?= htmlspecialchars($row['firstName']) ?></td>
                        <td class="name-cell"><?= htmlspecialchars($row['lastName']) ?></td>
                        <td><?= $row['email'] ? htmlspecialchars($row['email']) : '<span class="null-val">—</span>' ?></td>
                        <td><?= $row['city']  ? htmlspecialchars($row['city'])  : '<span class="null-val">—</span>' ?></td>
                        <td><?= $row['courseName']   ? '<span class="badge badge-course">'.htmlspecialchars($row['courseName']).'</span>'   : '<span class="null-val">—</span>' ?></td>
                        <td><?= $row['enrolledYear']  ? '<span class="badge badge-year">'.htmlspecialchars($row['enrolledYear']).'</span>'    : '<span class="null-val">—</span>' ?></td>
                        <td><?= $row['birthDate'] ? htmlspecialchars($row['birthDate']) : '<span class="null-val">—</span>' ?></td>
                        <td><?= htmlspecialchars($row['createdBy']) ?></td>
                        <td>
                            <div class="actions">
                                <a href="edit.php?id=<?= urlencode($row['studentID']) ?>" class="btn btn-edit">
                                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    Edit
                                </a>
                                <button onclick="confirmDelete('<?= htmlspecialchars(addslashes($row['studentID'])) ?>','<?= htmlspecialchars(addslashes($row['firstName'].' '.$row['lastName'])) ?>')" class="btn btn-delete">
                                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <p>No student records found. Add your first student to get started.</p>
                <a href="add.php" class="btn btn-primary">+ Add First Student</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Delete Confirm Modal -->
<div id="delModal" class="modal-overlay" style="display:none;">
    <div class="modal">
        <div class="modal-icon">
            <svg width="20" height="20" fill="none" stroke="#f87171" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
        </div>
        <h3>Delete Student</h3>
        <p id="delText">Are you sure you want to permanently delete this student?</p>
        <div class="modal-actions">
            <a id="delBtn" href="#" class="btn btn-danger">Yes, Delete</a>
            <button onclick="closeModal()" class="btn btn-secondary">Cancel</button>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('delText').textContent = 'Delete "' + name + '" (ID: ' + id + ')? This cannot be undone.';
    document.getElementById('delBtn').href = 'delete.php?id=' + encodeURIComponent(id);
    document.getElementById('delModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('delModal').style.display = 'none';
}
document.getElementById('delModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
</body>
</html>
