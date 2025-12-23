<?php
require 'includes/header.php';

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(",", $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $file = fopen("students.txt", "a");
    $skills = implode("|", $skillsArray);
    fwrite($file, "$name,$email,$skills\n");
    fclose($file);
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skillsInput = $_POST['skills'];

        if (empty($name) || empty($email) || empty($skillsInput)) {
            throw new Exception("All fields are required.");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format.");
        }

        $skillsArray = cleanSkills($skillsInput);
        saveStudent($name, $email, $skillsArray);

        echo "<p style='color:green;'>Student saved successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: {$e->getMessage()}</p>";
    }
}
?>

<h2>Add Student</h2>
<form method="POST">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Skills:<input type="text" name="skills"><br><br>
    <button type="submit">Save Student</button>
</form>

<?php
require 'includes/footer.php';
?>