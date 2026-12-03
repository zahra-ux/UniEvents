<?php
// Roll Number: S3F23UBSCS083
// Group Leader: Hijab Zahra - S3F23UBSCS083
// Group Member: Arooj Fatima - S3F23UBSCS079

$method = $_SERVER["REQUEST_METHOD"];

if ($method == "POST") {
    $data = $_POST;
} else {
    $data = $_GET;
}

function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$name = $data["student_name"] ?? "";
$email = $data["email"] ?? "";
$date = $data["event_date"] ?? "";
$event = $data["event_name"] ?? "";
$mode = $data["mode"] ?? "";
$message = $data["message"] ?? "";
$roll = $data["roll_number"] ?? "";

$interests = $data["interests"] ?? [];

if (!is_array($interests)) {
    $interests = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details | UCP Events</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #eaf5ff;
            padding: 30px 15px;
            color: #263c52;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(30, 75, 120, 0.10);
        }

        h1 {
            color: #214d78;
            text-align: center;
        }

        .status {
            text-align: center;
            color: #377eb8;
            margin-bottom: 25px;
        }

        .detail {
            padding: 13px;
            border-bottom: 1px solid #e1edf7;
        }

        strong {
            color: #214d78;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            background: #377eb8;
            color: white;
            padding: 12px;
            text-decoration: none;
            border-radius: 7px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Registration Details</h1>

    <p class="status">
        Form submitted successfully using <?php echo safe($method); ?> method.
    </p>

    <div class="detail">
        <strong>Student Name:</strong>
        <?php echo safe($name); ?>
    </div>

    <div class="detail">
        <strong>Email:</strong>
        <?php echo safe($email); ?>
    </div>

    <div class="detail">
        <strong>Preferred Date:</strong>
        <?php echo safe($date); ?>
    </div>

    <div class="detail">
        <strong>Selected Event:</strong>
        <?php echo safe($event); ?>
    </div>

    <div class="detail">
        <strong>Participation Mode:</strong>
        <?php echo safe($mode); ?>
    </div>

    <div class="detail">
        <strong>Areas of Interest:</strong>
        <?php
        if (count($interests) > 0) {
            echo safe(implode(", ", $interests));
        } else {
            echo "None selected";
        }
        ?>
    </div>

    <div class="detail">
        <strong>Message:</strong>
        <?php echo nl2br(safe($message)); ?>
    </div>

    <div class="detail">
        <strong>Roll Number:</strong>
        <?php echo safe($roll); ?>
    </div>

    <a href="project_form.html" class="back">Back to Registration Form</a>

</div>

</body>
</html>