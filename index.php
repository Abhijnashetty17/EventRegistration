
<?php
$events = [
    "Coding Competition" => "15 January 2027",
    "Technical Quiz" => "17 January 2027",
    "Paper Presentation" => "20 January 2027",
    "Web Development Workshop" => "22 January 2027",
    "Project Exhibition" => "25 January 2027",
    "Cultural Events" => "28 January 2027"
];

$departments = ["AIML", "AIDS", "CSE", "MECH", "CIVIL", "ECE"];
$semesters = [
    "1st Semester", "2nd Semester", "3rd Semester", "4th Semester",
    "5th Semester", "6th Semester", "7th Semester", "8th Semester"
];

$errors = [];
$submitted = false;

$name = $gender = $email = $phone = $department = $semester = "";
$selectedEvents = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = $_POST["department"] ?? "";
    $semester = $_POST["semester"] ?? "";
    $selectedEvents = $_POST["events"] ?? [];

    if ($name === "") $errors[] = "Please enter your name.";
    if (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $errors[] = "Please select a valid gender.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must contain exactly 10 digits.";
    }
    if (!in_array($department, $departments, true)) {
        $errors[] = "Please select a valid department.";
    }
    if (!in_array($semester, $semesters, true)) {
        $errors[] = "Please select a valid semester.";
    }
    if (!is_array($selectedEvents) || count($selectedEvents) === 0) {
        $errors[] = "Please select at least one event.";
    } else {
        foreach ($selectedEvents as $event) {
            if (!array_key_exists($event, $events)) {
                $errors[] = "Invalid event selection.";
                break;
            }
        }
    }

    if (empty($errors)) {
        $submitted = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <?php if ($submitted): ?>

        <div class="success-card">
            <h1>Registration Successful!</h1>
            <p>Thank you for registering. Here are your details.</p>

            <div class="details">
                <p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
                <p><strong>Gender:</strong> <?= htmlspecialchars($gender) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
                <p><strong>Department:</strong> <?= htmlspecialchars($department) ?></p>
                <p><strong>Semester:</strong> <?= htmlspecialchars($semester) ?></p>

                <h3>Selected Events</h3>
                <?php foreach ($selectedEvents as $event): ?>
                    <p>
                        <?= htmlspecialchars($event) ?> —
                        <?= htmlspecialchars($events[$event]) ?>
                    </p>
                <?php endforeach; ?>
            </div>

            <a class="back-button" href="index.php">Register Another Student</a>
        </div>

    <?php else: ?>

        <div class="form-card">
            <h1>Event Registration</h1>
            <p class="subtitle">Register now and be part of the excitement!</p>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php" id="registrationForm">

                <label>Full Name</label>
                <input type="text" name="name"
                    value="<?= htmlspecialchars($name) ?>"
                    placeholder="Enter your full name" required>

                <label>Gender</label>
                <div class="gender-options">
                    <?php foreach (["Male", "Female", "Other"] as $option): ?>
                        <label>
                            <input type="radio" name="gender"
                                value="<?= $option ?>"
                                <?= $gender === $option ? "checked" : "" ?> required>
                            <?= $option ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <label>Email Address</label>
                <input type="email" name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    placeholder="Enter your email" required>

                <label>Phone Number</label>
                <input type="tel" name="phone"
                    value="<?= htmlspecialchars($phone) ?>"
                    placeholder="10-digit phone number"
                    pattern="[0-9]{10}" maxlength="10" required>

                <label>Department</label>
                <select name="department" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept ?>"
                            <?= $department === $dept ? "selected" : "" ?>>
                            <?= $dept ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Semester</label>
                <select name="semester" required>
                    <option value="">Select Semester</option>
                    <?php foreach ($semesters as $sem): ?>
                        <option value="<?= $sem ?>"
                            <?= $semester === $sem ? "selected" : "" ?>>
                            <?= $sem ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Select Events</label>
                <p class="event-hint">You can select more than one event.</p>

                <div class="event-list">
                    <?php foreach ($events as $event => $date): ?>
                        <label class="event-option">
                            <input type="checkbox" name="events[]"
                                value="<?= htmlspecialchars($event) ?>"
                                <?= in_array($event, $selectedEvents, true) ? "checked" : "" ?>>
                            <span>
                                <strong><?= htmlspecialchars($event) ?></strong>
                                <small>📅 <?= htmlspecialchars($date) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <button type="submit">Submit Registration</button>

            </form>
        </div>

    <?php endif; ?>

</div>

<script src="script.js"></script>
</body>
</html>
