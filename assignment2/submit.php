<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: index.html"); exit; }
$fields = ["name"=>"Full name", "usn"=>"USN", "email"=>"Email", "phone"=>"Phone", "dob"=>"Date of birth", "branch"=>"Branch"];
$data = [];
$ok = true;
foreach ($fields as $key => $label) {
    $data[$key] = trim($_POST[$key] ?? "");
    if ($data[$key] === "") $ok = false;
}
if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL) || !preg_match('/^[6-9][0-9]{9}$/', $data["phone"])) $ok = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<?php if ($ok): ?>
<h1>Registration successful</h1>
<table>
<?php foreach ($fields as $key => $label): ?>
<tr><th><?= $label ?></th><td><?= htmlspecialchars($data[$key]) ?></td></tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<h1>Registration failed</h1>
<p>Some details are missing or invalid. Go back and check the form.</p>
<?php endif; ?>
<p><a href="index.html">Back to the form</a></p>
</main>
</body>
</html>
