<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!isset($_FILES['portfolio'])) {
            throw new RuntimeException('No file provided.');
        }

        $storedName = uploadPortfolioFile($_FILES['portfolio']);
        $message = 'File uploaded successfully as ' . htmlspecialchars($storedName, ENT_QUOTES, 'UTF-8');
    } catch (Throwable $th) {
        $error = $th->getMessage();
    }
}
?>

<section>
    <h2>Upload Portfolio File</h2>

    <?php if ($message): ?>
        <div class="success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" action="upload.php" enctype="multipart/form-data">
        <label>
            Choose File (PDF, JPG, PNG, max 2MB):
            <input type="file" name="portfolio" accept=".pdf,.jpg,.jpeg,.png" required>
        </label>
        <button type="submit">Upload</button>
    </form>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';

