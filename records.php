<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$dbPath = getenv('DB_PATH') ?: (__DIR__ . '/students.db');
$db = new PDO('sqlite:' . $dbPath);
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

$records = $db->query(
    'SELECT * FROM students ORDER BY id DESC'
)->fetchAll(PDO::FETCH_ASSOC);

$subjects = [
    'subject1' => 'Subject 1',
    'subject2' => 'Subject 2',
    'subject3' => 'Subject 3',
    'subject4' => 'Subject 4',
    'subject5' => 'Subject 5',
    'subject6' => 'Subject 6',
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Submitted Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <header class="page-header">
        <p class="eyebrow">ASSIGNMENT 2</p>
        <h1>Submitted Records</h1>
        <p>Saved student form submissions.</p>
    </header>

    <?php if (isset($_GET['saved'])): ?>
        <div class="success-message" role="status">
            Your submission was saved.
        </div>
    <?php endif; ?>

    <?php if (!$records): ?>
        <section class="card">
            <p>No submissions have been saved yet.</p>
        </section>
    <?php else: ?>
        <?php foreach ($records as $record): ?>
            <?php
            $recordMarks = json_decode($record['marks'], true);
            if (!is_array($recordMarks)) {
                $recordMarks = [];
            }
            ?>

            <section class="card record">
                <h2><?= e($record['name']) ?></h2>

                <dl class="details">
                    <div>
                        <dt>USN</dt>
                        <dd><?= e($record['usn']) ?></dd>
                    </div>
                    <div>
                        <dt>Semester</dt>
                        <dd><?= e((string)$record['semester']) ?></dd>
                    </div>
                    <div>
                        <dt>Branch</dt>
                        <dd><?= e($record['branch']) ?></dd>
                    </div>
                    <div>
                        <dt>Date of birth</dt>
                        <dd><?= e($record['dob']) ?></dd>
                    </div>
                    <div>
                        <dt>Phone number</dt>
                        <dd><?= e($record['phone']) ?></dd>
                    </div>

                    <?php foreach ($subjects as $key => $label): ?>
                        <div>
                            <dt><?= e($label) ?> marks</dt>
                            <dd>
                                <?= e((string)($recordMarks[$key] ?? '—')) ?> / 100
                            </dd>
                        </div>
                    <?php endforeach; ?>

                    <div>
                        <dt>Submitted</dt>
                        <dd><?= e($record['submitted_at']) ?></dd>
                    </div>
                </dl>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a class="button secondary" href="index.php">Back to form</a></p>
    <footer>Assignment 2 · Student records</footer>
</main>
</body>
</html>
