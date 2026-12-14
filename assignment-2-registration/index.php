<?php
// Assignment 2: Online Student Registration Form
// The form is validated on the server and the submitted details are displayed.
// This demonstration does not store registrations in a database.

function escape_html($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_post_value($name)
{
    if (!isset($_POST[$name]) || !is_string($_POST[$name])) {
        return '';
    }

    return trim($_POST[$name]);
}

function is_valid_date($date)
{
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);

    return $parsed !== false && $parsed->format('Y-m-d') === $date;
}

$fields = array(
    'full_name' => '',
    'usn' => '',
    'email' => '',
    'phone' => '',
    'dob' => '',
    'course' => '',
    'gender' => '',
    'address' => ''
);

$errors = array();
$is_submitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$is_success = false;

if ($is_submitted) {
    foreach ($fields as $key => $value) {
        $fields[$key] = get_post_value($key);
    }

    if ($fields['full_name'] === '') {
        $errors[] = 'Enter your full name.';
    } elseif (strlen($fields['full_name']) > 100) {
        $errors[] = 'Full name must be 100 characters or fewer.';
    }

    if ($fields['usn'] === '') {
        $errors[] = 'Enter your USN.';
    } elseif (strlen($fields['usn']) > 30) {
        $errors[] = 'USN must be 30 characters or fewer.';
    }

    if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (!preg_match('/^[0-9]{10}$/', $fields['phone'])) {
        $errors[] = 'Enter a valid 10-digit phone number.';
    }

    if (!is_valid_date($fields['dob'])) {
        $errors[] = 'Select a valid date of birth.';
    }

    $allowed_courses = array(
        'Computer Science',
        'Information Science',
        'Electronics',
        'Other'
    );

    if (!in_array($fields['course'], $allowed_courses, true)) {
        $errors[] = 'Select a course.';
    }

    $allowed_genders = array('Male', 'Female', 'Other');

    if (!in_array($fields['gender'], $allowed_genders, true)) {
        $errors[] = 'Select a gender.';
    }

    if ($fields['address'] === '') {
        $errors[] = 'Enter your address.';
    } elseif (strlen($fields['address']) > 1000) {
        $errors[] = 'Address must be 1000 characters or fewer.';
    }

    $is_success = empty($errors);
}

$labels = array(
    'full_name' => 'Full Name',
    'usn' => 'USN',
    'email' => 'Email',
    'phone' => 'Phone',
    'dob' => 'Date of Birth',
    'course' => 'Course',
    'gender' => 'Gender',
    'address' => 'Address'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
    <h1>Student Registration Form</h1>

    <?php if ($is_success): ?>
        <section class="panel">
            <h2>Registration Successful</h2>
            <p>Thank you, <?php echo escape_html($fields['full_name']); ?>. Your submitted details are shown below.</p>

            <table>
                <tbody>
                <?php foreach ($labels as $key => $label): ?>
                    <tr>
                        <th><?php echo escape_html($label); ?></th>
                        <td>
                            <?php
                            if ($key === 'address') {
                                echo nl2br(escape_html($fields[$key]));
                            } else {
                                echo escape_html($fields[$key]);
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <a href="index.php">Back to Registration Form</a>
        </section>

    <?php else: ?>

        <?php if (!empty($errors)): ?>
            <section class="panel error" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo escape_html($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <form class="panel" id="registration-form" method="post" action="index.php">
            <div class="grid">
                <label>Full Name
                    <input type="text" name="full_name" maxlength="100" autocomplete="name"
                           value="<?php echo escape_html($fields['full_name']); ?>" required>
                </label>

                <label>USN
                    <input type="text" name="usn" maxlength="30"
                           value="<?php echo escape_html($fields['usn']); ?>" required>
                </label>

                <label>Email
                    <input type="email" name="email" autocomplete="email"
                           value="<?php echo escape_html($fields['email']); ?>" required>
                </label>

                <label>Phone
                    <input type="tel" id="phone" name="phone" maxlength="10" inputmode="numeric"
                           autocomplete="tel" value="<?php echo escape_html($fields['phone']); ?>" required>
                </label>

                <label>Date of Birth
                    <input type="date" name="dob"
                           value="<?php echo escape_html($fields['dob']); ?>" required>
                </label>

                <label>Course
                    <select name="course" required>
                        <option value="">Select course</option>
                        <?php foreach ($allowed_courses as $course): ?>
                            <option value="<?php echo escape_html($course); ?>"
                                <?php echo ($fields['course'] === $course) ? 'selected' : ''; ?>>
                                <?php echo escape_html($course); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <fieldset>
                    <legend>Gender</legend>
                    <?php foreach ($allowed_genders as $gender): ?>
                        <label class="choice">
                            <input type="radio" name="gender" value="<?php echo escape_html($gender); ?>"
                                <?php echo ($fields['gender'] === $gender) ? 'checked' : ''; ?> required>
                            <?php echo escape_html($gender); ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <label class="wide">Address
                    <textarea name="address" rows="3" maxlength="1000" required><?php echo escape_html($fields['address']); ?></textarea>
                </label>
            </div>

            <button type="submit">Submit Registration</button>
            <button type="reset" class="secondary">Clear Form</button>
        </form>
    <?php endif; ?>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/registration.js"></script>
</body>
</html>
