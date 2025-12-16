<?php

/**
 * Format a student's name with proper casing.
 */
function formatName(string $name): string
{
    $clean = trim($name);
    return ucwords(strtolower($clean));
}

/**
 * Validate an email address.
 */
function validateEmail(string $email): bool
{
    return (bool) filter_var(trim($email), FILTER_VALIDATE_EMAIL);
}

/**
 * Convert a comma-separated skills string into a clean array.
 */
function cleanSkills(string $string): array
{
    $parts = explode(',', $string);
    $trimmed = array_map('trim', $parts);
    $filtered = array_filter($trimmed, static function ($value) {
        return $value !== '';
    });

    return array_values($filtered);
}

/**
 * Persist a student record to the students.txt file.
 *
 * @throws InvalidArgumentException
 * @throws RuntimeException
 */
function saveStudent(string $name, string $email, array $skillsArray): void
{
    $formattedName = formatName($name);

    if ($formattedName === '') {
        throw new InvalidArgumentException('Name is required.');
    }

    if (!validateEmail($email)) {
        throw new InvalidArgumentException('Email is invalid.');
    }

    if (empty($skillsArray)) {
        throw new InvalidArgumentException('Please provide at least one skill.');
    }

    $skillsString = implode(',', $skillsArray);
    $line = $formattedName . '|' . strtolower(trim($email)) . '|' . $skillsString . PHP_EOL;

    $path = __DIR__ . '/../students.txt';
    $result = @file_put_contents($path, $line, FILE_APPEND | LOCK_EX);

    if ($result === false) {
        throw new RuntimeException('Could not write to students.txt.');
    }
}

/**
 * Handle portfolio file uploads with validation.
 *
 * @throws RuntimeException
 */
function uploadPortfolioFile(array $file): string
{
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new RuntimeException('Invalid upload payload.');
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            throw new RuntimeException('No file sent.');
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new RuntimeException('File exceeds the maximum size.');
        default:
            throw new RuntimeException('Unexpected upload error.');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('File must be under 2MB.');
    }

    $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Invalid file format. Only PDF, JPG, PNG allowed.');
    }

    $base = pathinfo($file['name'], PATHINFO_FILENAME);
    $safeBase = preg_replace('/[^a-z0-9_-]/i', '_', strtolower($base));
    $safeBase = $safeBase ?: 'portfolio';
    $newName = $safeBase . '_' . time() . '.' . $extension;

    $uploadsDir = __DIR__ . '/../uploads';

    if (!is_dir($uploadsDir) && !mkdir($uploadsDir, 0775, true)) {
        throw new RuntimeException('Failed to create uploads directory.');
    }

    if (!is_writable($uploadsDir)) {
        throw new RuntimeException('Uploads directory is not writable.');
    }

    $destination = $uploadsDir . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Failed to move uploaded file.');
    }

    return $newName;
}

