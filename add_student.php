<?php
require_once 'includes/header.php';
require_once 'functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name']);
        if (empty($name)) throw new Exception("Name is required.");

        $email = validateEmail($_POST['email']);

        $skillsArray = cleanSkills($_POST['skills']);
        if (empty($skillsArray)) throw new Exception("At least one skill is required.");

        saveStudent($name, $email, $skillsArray);

        $message = '<p class="success">Student information saved successfully.</p>';
    } catch (Exception $e) {
        $message = '<p class="error">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
}
?>

<h2>Add Student Info</h2>
<?= $message ?>

<form method="post">
    <p>
        <label>Name:<br>
            <input type="text" name="name" required ">
        </label>
    </p>
    <p>
        <label>Email:<br>
            <input type="email" name="email" required ">
        </label>
    </p>
    <p>
        <label>Skills (comma-separated):<br>
            <input type="text" name="skills" required placeholder="e.g. PHP, HTML, JavaScript">
        </label>
    </p>
    <p><button type="submit">Save Student</button></p>
</form>

<?php require_once 'includes/footer.php'; ?>