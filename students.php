<?php
require_once 'includes/header.php';
?>

<h2>View Students</h2>

<?php
$file = 'data/students.txt';

if (!file_exists($file) || filesize($file) === 0) {
    echo '<p>No students registered yet.</p>';
} else {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo '<table border="1" cellpadding="8" cellspacing="0">';
    echo '<tr><th>Name</th><th>Email</th><th>Skills</th></tr>';

    foreach ($lines as $line) {
        list($name, $email, $skillsStr) = explode('|', $line, 3);
        $skillsArray = explode(',', $skillsStr);

        echo '<tr>';
        echo '<td>' . htmlspecialchars($name) . '</td>';
        echo '<td>' . htmlspecialchars($email) . '</td>';
        echo '<td><ul>';
        foreach ($skillsArray as $skill) {
            echo '<li>' . htmlspecialchars(trim($skill)) . '</li>';
        }
        echo '</ul></td>';
        echo '</tr>';
    }
    echo '</table>';
}
?>

<?php require_once 'includes/footer.php'; ?>