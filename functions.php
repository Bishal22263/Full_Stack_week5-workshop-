<?php

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format.");
    }
    return $email;
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    $cleaned = [];
    foreach ($skills as $skill) {
        $skill = trim($skill);
        if ($skill !== '') {
            $cleaned[] = ucfirst(strtolower($skill));
        }
    }
    return $cleaned;
}

function saveStudent($name, $email, $skillsArray) {
    $line = $name . "|" . $email . "|" . implode(',', $skillsArray) . PHP_EOL;
    $result = file_put_contents('data/students.txt', $line, FILE_APPEND | LOCK_EX);
    if ($result === false) {
        throw new Exception("Failed to save student data to file.");
    }
}


?>