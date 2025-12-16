<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$students = [];
$filePath = __DIR__ . '/students.txt';

if (file_exists($filePath)) {
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        [$name, $email, $skills] = array_pad(explode('|', $line), 3, '');
        $skillsArray = $skills !== '' ? explode(',', $skills) : [];
        $students[] = [
            'name' => $name,
            'email' => $email,
            'skills' => $skillsArray,
        ];
    }
}
?>

<section>
    <h2>Students</h2>

    <?php if (empty($students)): ?>
        <p>No students have been added yet.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Skills</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <?php
                        $skillList = array_map(static function ($skill) {
                            return htmlspecialchars(trim($skill), ENT_QUOTES, 'UTF-8');
                        }, $student['skills']);
                        echo implode(', ', $skillList);
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';

