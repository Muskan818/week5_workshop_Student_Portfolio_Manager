<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $skillsInput = $_POST['skills'] ?? '';

        $skillsArray = cleanSkills($skillsInput);

        saveStudent($name, $email, $skillsArray);

        $message = 'Student information saved successfully.';
    } catch (Throwable $th) {
        $error = $th->getMessage();
    }
}
?>

<section>
    <h2>Add Student Info</h2>

    <?php if ($message): ?>
        <div class="success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" action="add_student.php">
        <label>
            Name:
            <input type="text" name="name" required>
        </label>
        <label>
            Email:
            <input type="email" name="email" required>
        </label>
        <label>
            Skills (comma-separated):
            <input type="text" name="skills" placeholder="PHP, HTML, CSS" required>
        </label>
        <button type="submit">Save Student</button>
    </form>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';

