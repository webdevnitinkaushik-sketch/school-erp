<?php
include 'db.php';

$parent_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$parent_result = $conn->query("SELECT * FROM parents WHERE id = $parent_id");
$parent = $parent_result ? $parent_result->fetch_assoc() : null;
$students = $parent ? $conn->query("SELECT * FROM students WHERE parent_id = $parent_id") : null;
?>

<?php include 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <?php if (!$parent): ?>
            <div class="alert alert-danger">Parent not found. <a href="view-all.php" class="alert-link">View all parents</a>.</div>
        <?php else: ?>
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-body">
                    <h2 class="card-title mb-3">Parent Details</h2>
                    <p class="mb-1"><strong>Father:</strong> <?= htmlspecialchars($parent['father_name']) ?></p>
                    <p class="mb-0"><strong>Mother:</strong> <?= htmlspecialchars($parent['mother_name']) ?></p>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h3 class="card-title mb-3">Students with Same Parent</h3>
                    <?php
                    $names = [];
                    $photos = [];
                    while ($row = $students->fetch_assoc()) {
                        $names[] = htmlspecialchars($row['name']);
                        $photos[] = $row['student_photo'];
                    }
                    ?>

                    <div class="mb-3">
                        <span class="text-muted">Names:</span>
                        <span class="fw-semibold"><?= implode(', ', $names) ?></span>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <?php foreach ($photos as $photo): ?>
                            <img src="uploads/<?= htmlspecialchars($photo) ?>" alt="Student photo" class="student-photo">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="view-all.php" class="btn btn-outline-primary">Back to All Parents</a>
                <a href="index.php" class="btn btn-secondary">Add Another Student</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>