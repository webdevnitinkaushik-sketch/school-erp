<?php
include 'db.php';

// Get all parents
$parents = $conn->query("SELECT * FROM parents ORDER BY created_at DESC");
?>

<?php include 'header.php'; ?>

<div class="row">
    <div class="col-lg-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1">All Students with Parents</h1>
                <p class="text-muted mb-0">Browse every parent and their linked students.</p>
            </div>
            <a href="index.php" class="btn btn-primary">Add New Student</a>
        </div>

        <?php if (!$parents || $parents->num_rows === 0): ?>
            <div class="alert alert-info">No parents found yet. Start by adding a student.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php while ($parent = $parents->fetch_assoc()):
                    $parent_id = $parent['id'];
                    $students = $conn->query("SELECT * FROM students WHERE parent_id = $parent_id");
                    $names = [];
                    $photos = [];
                    while ($row = $students->fetch_assoc()) {
                        $names[] = htmlspecialchars($row['name']);
                        $photos[] = $row['student_photo'];
                    }
                ?>
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-2">Parent: <?= htmlspecialchars($parent['father_name']) ?> & <?= htmlspecialchars($parent['mother_name']) ?></h5>
                                <p class="text-muted mb-3">Students: <span class="fw-semibold"><?= implode(', ', $names) ?></span></p>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <?php foreach ($photos as $photo): ?>
                                        <img src="uploads/<?= htmlspecialchars($photo) ?>" alt="Student photo" class="student-photo">
                                    <?php endforeach; ?>
                                </div>
                                <a href="view.php?id=<?= $parent_id ?>" class="btn btn-sm btn-outline-primary">View Parent Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
<parameter name="filePath">c:\xampp\htdocs\student-erp\view-all.php