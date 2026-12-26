<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$db = new PDO('sqlite:' . __DIR__ . '/students.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("
    CREATE TABLE IF NOT EXISTS students (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        usn TEXT NOT NULL,
        semester INTEGER NOT NULL,
        branch TEXT NOT NULL,
        dob TEXT NOT NULL,
        phone TEXT NOT NULL,
        marks TEXT NOT NULL,
        submitted_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )
");

$subjects = [
    'subject1' => 'Subject 1',
    'subject2' => 'Subject 2',
    'subject3' => 'Subject 3',
    'subject4' => 'Subject 4',
    'subject5' => 'Subject 5',
    'subject6' => 'Subject 6',
];

$data = [
    'name' => trim($_POST['name'] ?? ''),
    'usn' => trim($_POST['usn'] ?? ''),
    'semester' => trim($_POST['semester'] ?? ''),
    'branch' => trim($_POST['branch'] ?? ''),
    'dob' => trim($_POST['dob'] ?? ''),
    'phone' => trim($_POST['phone'] ?? ''),
];

$marks = [];
foreach ($subjects as $key => $label) {
    $marks[$key] = trim($_POST[$key] ?? '');
}

$errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    foreach (['name', 'usn', 'semester', 'branch', 'dob', 'phone'] as $field) {
        if ($data[$field] === '') {
            $errors[] = ucfirst($field) . ' is required.';
        }
    }

    if (
        $data['semester'] !== '' &&
        (!ctype_digit($data['semester']) ||
            (int)$data['semester'] < 1 ||
            (int)$data['semester'] > 8)
    ) {
        $errors[] = 'Semester must be a number from 1 to 8.';
    }

    if (
        $data['phone'] !== '' &&
        !preg_match('/^[0-9]{10}$/', $data['phone'])
    ) {
        $errors[] = 'Phone number must contain exactly 10 digits.';
    }

    foreach ($subjects as $key => $label) {
        if (
            $marks[$key] === '' ||
            !is_numeric($marks[$key]) ||
            (float)$marks[$key] < 0 ||
            (float)$marks[$key] > 100
        ) {
            $errors[] = "$label marks must be between 0 and 100.";
        }
    }

    if (!$errors) {
        $save = $db->prepare("
            INSERT INTO students
                (name, usn, semester, branch, dob, phone, marks)
            VALUES
                (:name, :usn, :semester, :branch, :dob, :phone, :marks)
        ");

        $save->execute([
            ':name' => $data['name'],
            ':usn' => $data['usn'],
            ':semester' => (int)$data['semester'],
            ':branch' => $data['branch'],
            ':dob' => $data['dob'],
            ':phone' => $data['phone'],
            ':marks' => json_encode($marks, JSON_THROW_ON_ERROR),
        ]);

        // Redirect after saving so refreshing the page won't submit it again.
        header('Location: records.php?saved=1');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Information and Marks</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
<main class="container">
    <header class="page-header">
        <p class="eyebrow">ASSIGNMENT 2</p>
        <h1>Student Information</h1>
        <p>Enter your details and marks for six subjects.</p>
    </header>

    <?php if ($errors): ?>
        <div class="alert" role="alert">
            <strong>Please correct the following:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="card" id="student-form" method="post" action="index.php">
        <div class="field">
            <label for="name">Name <span>*</span></label>
            <input id="name" name="name" type="text" maxlength="100"
                   autocomplete="name" required value="<?= e($data['name']) ?>">
        </div>

        <div class="field">
            <label for="usn">USN <span>*</span></label>
            <input id="usn" name="usn" type="text" maxlength="30"
                   required value="<?= e($data['usn']) ?>">
        </div>

        <div class="field">
            <label for="semester">Semester (1–8) <span>*</span></label>
            <input id="semester" name="semester" type="number" min="1" max="8"
                   required value="<?= e($data['semester']) ?>">
        </div>

        <div class="field">
            <label for="branch">Branch <span>*</span></label>
            <select id="branch" name="branch" required>
                <option value="">Select your branch</option>
                <?php foreach (['CSE', 'ISE', 'ECE', 'EEE', 'ME', 'CIVIL', 'Other'] as $branch): ?>
                    <option value="<?= e($branch) ?>"
                        <?= $data['branch'] === $branch ? 'selected' : '' ?>>
                        <?= e($branch) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="dob">Date of birth <span>*</span></label>
            <input id="dob" name="dob" type="date" required
                   value="<?= e($data['dob']) ?>">
        </div>

        <div class="field">
            <label for="phone">Phone number <span>*</span></label>
            <input id="phone" name="phone" type="tel" inputmode="numeric"
                   pattern="[0-9]{10}" maxlength="10"
                   placeholder="10-digit phone number" required
                   value="<?= e($data['phone']) ?>">
            <small class="hint">Enter exactly 10 digits.</small>
        </div>

        <h2 class="section-title">Subject Marks</h2>
        <p class="muted">Enter marks from 0 to 100 for each subject.</p>

        <?php foreach ($subjects as $key => $label): ?>
            <div class="field">
                <label for="<?= e($key) ?>"><?= e($label) ?> <span>*</span></label>
                <input id="<?= e($key) ?>" name="<?= e($key) ?>" type="number"
                       min="0" max="100" step="0.01" required
                       value="<?= e($marks[$key]) ?>">
            </div>
        <?php endforeach; ?>

        <button class="button" type="submit">Submit details</button>
        <p class="form-note">All fields are required.</p>
        <p><a href="records.php">View all submitted records</a></p>
    </form>

    <footer>Assignment 2 · Online student form</footer>
</main>
</body>
</html>
