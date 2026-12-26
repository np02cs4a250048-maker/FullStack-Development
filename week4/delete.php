<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, course_name, MainImage
     FROM courses
     WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['MainImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['MainImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Delete Course | Koshi Academic Hub</title>
  <style>
    body { font-family: "Segoe UI", sans-serif; margin: 2rem; background: #f4f7fb; color: #142033; }
    .box { max-width: 520px; background: #fff; border: 1px solid #d6e0ec; border-radius: 12px; padding: 1.5rem; }
    button { margin-top: 1rem; padding: 0.65rem 1.2rem; background: #991b1b; color: #fff; border: 0; border-radius: 8px; cursor: pointer; }
    .error { color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; padding: 0.75rem 1rem; border-radius: 8px; }
    .cancel { display: inline-block; margin-left: 0.75rem; color: #164e87; text-decoration: none; }
  </style>
</head>
<body>
  <div class="box">
    <h1>Delete Course</h1>
    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <p>Are you sure you want to delete
      <strong><?= htmlspecialchars($record['course_name']) ?></strong>?</p>
    <form method="post">
      <button type="submit">Yes, delete</button>
      <a class="cancel" href="index.php">Cancel</a>
    </form>
  </div>
</body>
</html>