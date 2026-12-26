<?php
require __DIR__ . '/connect.php';

$errors = [];
$courseCode = '';
$courseName = '';
$instructorId = '';
$credits = '';

$instructors = $pdo->query('SELECT instructor_id, full_name FROM instructors ORDER BY full_name ASC')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseCode = trim($_POST['course_code'] ?? '');
    $courseName = trim($_POST['course_name'] ?? '');
    $instructorId = filter_var($_POST['instructor_id'] ?? '', FILTER_VALIDATE_INT);
    $credits = filter_var($_POST['credits'] ?? '', FILTER_VALIDATE_INT);

    if ($courseCode === '' || mb_strlen($courseCode) > 20) {
        $errors[] = 'Course code is required and must be 20 characters or fewer.';
    }
    if ($courseName === '' || mb_strlen($courseName) > 150) {
        $errors[] = 'Course name is required and must be 150 characters or fewer.';
    }
    if ($instructorId === false || $instructorId < 1) {
        $errors[] = 'Please select a valid instructor.';
    }
    if ($credits === false || $credits < 1) {
        $errors[] = 'Credits must be a whole number greater than 0.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }

        if (!$errors && $mime !== null) {
            $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            $imagePath = __DIR__ . '/uploads/' . $imageFile;
            if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                $errors[] = 'The image could not be saved.';
                $imageFile = null;
                $imagePath = null;
            }
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (course_code, course_name, Instructor_Id, credits, MainImage)
                 VALUES (:code, :name, :instructor_id, :credits, :image)'
            );
            $stmt->execute([
                'code' => $courseCode,
                'name' => $courseName,
                'instructor_id' => $instructorId,
                'credits' => $credits,
                'image' => $imageFile,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Course | Koshi Academic Hub</title>
  <style>
    body { font-family: "Segoe UI", sans-serif; margin: 2rem; background: #f4f7fb; color: #142033; }
    .box { max-width: 520px; background: #fff; border: 1px solid #d6e0ec; border-radius: 12px; padding: 1.5rem; }
    label { display: block; margin-top: 0.9rem; font-weight: 600; }
    input, select { width: 100%; padding: 0.55rem; margin-top: 0.3rem; border: 1px solid #b7c7db; border-radius: 8px; }
    button { margin-top: 1.2rem; padding: 0.65rem 1.2rem; background: #164e87; color: #fff; border: 0; border-radius: 8px; cursor: pointer; }
    .errors { color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; padding: 0.75rem 1.25rem; border-radius: 8px; }
    .back { display: inline-block; margin-left: 0.75rem; color: #164e87; text-decoration: none; }
  </style>
</head>
<body>
  <div class="box">
    <h1>Add Course</h1>
    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
      <label for="course_code">Course Code</label>
      <input type="text" id="course_code" name="course_code" value="<?= htmlspecialchars($courseCode) ?>">

      <label for="course_name">Course Name</label>
      <input type="text" id="course_name" name="course_name" value="<?= htmlspecialchars($courseName) ?>">

      <label for="instructor_id">Instructor</label>
      <select id="instructor_id" name="instructor_id">
        <option value="">Select instructor</option>
        <?php foreach ($instructors as $inst): ?>
          <option value="<?= (int) $inst['instructor_id'] ?>" <?= ((int) $instructorId === (int) $inst['instructor_id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($inst['full_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="credits">Credits</label>
      <input type="number" id="credits" name="credits" value="<?= htmlspecialchars((string) $credits) ?>">

      <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <button type="submit">Add</button>
      <a class="back" href="index.php">Cancel</a>
    </form>
  </div>
</body>
</html>