<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$fields = ['full_name'=>'', 'usn'=>'', 'email'=>'', 'phone'=>'', 'dob'=>'', 'course'=>'', 'gender'=>'', 'address'=>''];
$errors = [];
$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
if ($submitted) {
    foreach ($fields as $key => $value) {
        $fields[$key] = trim((string)($_POST[$key] ?? ''));
    }
    if ($fields['full_name'] === '') $errors[] = 'Enter your full name.';
    if ($fields['usn'] === '') $errors[] = 'Enter your USN.';
    if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9]{10}$/', $fields['phone'])) $errors[] = 'Enter a valid 10-digit phone number.';
    if ($fields['dob'] === '') $errors[] = 'Select your date of birth.';
    if (!in_array($fields['course'], ['Computer Science','Information Science','Electronics','Other'], true)) $errors[] = 'Select a course.';
    if (!in_array($fields['gender'], ['Male','Female','Other'], true)) $errors[] = 'Select a gender.';
    if ($fields['address'] === '') $errors[] = 'Enter your address.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Registration</title><link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
<h1>Student Registration Form</h1>
<?php if ($submitted && !$errors): ?>
<section class="panel"><h2>Registration Successful</h2><p>Thank you, <?=e($fields['full_name'])?>. Your details are shown below.</p>
<table><tbody>
<?php foreach (['full_name'=>'Full Name','usn'=>'USN','email'=>'Email','phone'=>'Phone','dob'=>'Date of Birth','course'=>'Course','gender'=>'Gender','address'=>'Address'] as $key=>$label): ?>
<tr><th><?=e($label)?></th><td><?=nl2br(e($fields[$key]))?></td></tr>
<?php endforeach; ?>
</tbody></table><a href="index.php">Submit Another Response</a></section>
<?php else: ?>
<?php if ($errors): ?><div class="error"><strong>Please correct:</strong><ul><?php foreach($errors as $error): ?><li><?=e($error)?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="panel" id="registration-form" method="post" action="index.php">
<div class="grid">
<label>Full Name<input name="full_name" required value="<?=e($fields['full_name'])?>"></label>
<label>USN<input name="usn" required value="<?=e($fields['usn'])?>"></label>
<label>Email<input type="email" name="email" required value="<?=e($fields['email'])?>"></label>
<label>Phone<input type="tel" id="phone" name="phone" maxlength="10" required value="<?=e($fields['phone'])?>"></label>
<label>Date of Birth<input type="date" name="dob" required value="<?=e($fields['dob'])?>"></label>
<label>Course<select name="course" required><option value="">Select course</option><?php foreach(['Computer Science','Information Science','Electronics','Other'] as $course): ?><option <?= $fields['course']===$course?'selected':'' ?>><?=e($course)?></option><?php endforeach; ?></select></label>
<fieldset><legend>Gender</legend><?php foreach(['Male','Female','Other'] as $gender): ?><label class="choice"><input type="radio" name="gender" value="<?=e($gender)?>" required <?= $fields['gender']===$gender?'checked':'' ?>> <?=e($gender)?></label><?php endforeach; ?></fieldset>
<label class="wide">Address<textarea name="address" rows="3" required><?=e($fields['address'])?></textarea></label>
</div><button type="submit">Submit Registration</button> <button type="reset" class="secondary">Clear Form</button>
</form>
<?php endif; ?>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="js/registration.js"></script>
</body></html>