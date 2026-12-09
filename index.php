<?php
session_start();

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = false;
$data = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'gender' => '',
    'dob' => '',
    'course' => '',
    'address' => ''
];

function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        $errors['general'] = "Invalid session. Please refresh the page.";
    }

    // Full Name Validation
    if (empty($data['name'])) {
        $errors['name'] = "Full name is required.";
    } elseif (!preg_match("/^[a-zA-Z .'-]{2,80}$/", $data['name'])) {
        $errors['name'] = "Enter a valid full name.";
    }

    // Email Validation
    if (empty($data['email'])) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Enter a valid email address.";
    }

    // Phone Validation
    $digits = preg_replace('/\D/', '', $data['phone']);

    if (empty($data['phone'])) {
        $errors['phone'] = "Phone number is required.";
    } elseif (strlen($digits) < 7 || strlen($digits) > 15) {
        $errors['phone'] = "Enter a valid phone number.";
    }

    // Gender Validation
    $genders = ['Male', 'Female', 'Other', 'Prefer not to say'];

    if (!in_array($data['gender'], $genders, true)) {
        $errors['gender'] = "Please select your gender.";
    }

    // Date of Birth Validation
    $date = DateTime::createFromFormat('Y-m-d', $data['dob']);

    if (!$date || $date->format('Y-m-d') !== $data['dob']
        || $date > new DateTime('today')) {
        $errors['dob'] = "Enter a valid date of birth.";
    }

    // Course Validation
    if (empty($data['course'])) {
        $errors['course'] = "Course/Department is required.";
    }

    // Address Validation
    if (empty($data['address'])) {
        $errors['address'] = "Address is required.";
    }

    if (empty($errors)) {
        $success = true;
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Online Registration Form</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #e8f0fc, #f5f8ff);
    min-height: 100vh;
    padding: 35px 15px;
    color: #27364a;
}

.container {
    max-width: 750px;
    margin: auto;
}

.header {
    text-align: center;
    margin-bottom: 25px;
}

.header h1 {
    color: #24589b;
    font-size: 32px;
    margin-bottom: 10px;
}

.header p {
    color: #718096;
    font-size: 14px;
}

.form-card {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 35px rgba(40, 75, 120, 0.12);
}

.form-title {
    text-align: center;
    color: #285c9e;
    font-size: 27px;
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 22px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 9px;
    font-size: 15px;
    color: #303b49;
}

.required {
    color: #e14b5a;
}

input, select, textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccd5e0;
    border-radius: 6px;
    font-size: 15px;
    outline: none;
    background: #fff;
    transition: 0.3s;
}

input:focus, select:focus, textarea:focus {
    border-color: #3269b0;
    box-shadow: 0 0 5px rgba(50, 105, 176, 0.25);
}

textarea {
    resize: vertical;
    min-height: 110px;
}

.error {
    color: #d33d4d;
    font-size: 12px;
    margin-top: 6px;
    display: block;
}

.submit-btn {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 6px;
    background: linear-gradient(120deg, #316bb7, #204f91);
    color: white;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: #173f79;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(30, 79, 145, 0.2);
}

.success {
    text-align: center;
    padding: 20px;
    margin-bottom: 25px;
    border-radius: 8px;
    background: #e8f8ef;
    color: #16834f;
}

.success h2 {
    margin-bottom: 8px;
}

.result {
    background: #f5f8fd;
    padding: 15px;
    margin: 12px 0;
    border-radius: 6px;
    overflow-wrap: anywhere;
}

.result strong {
    color: #24589b;
}

.new-btn {
    display: block;
    text-align: center;
    background: #285c9e;
    color: white;
    padding: 14px;
    margin-top: 25px;
    text-decoration: none;
    border-radius: 6px;
}

.footer {
    text-align: center;
    margin-top: 25px;
    color: #8290a2;
    font-size: 12px;
}

@media(max-width: 600px) {
    .form-card {
        padding: 25px 18px;
    }

    .header h1 {
        font-size: 25px;
    }

    .form-title {
        font-size: 23px;
    }
}

</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Online Registration Portal</h1>
        <p>Welcome! Please complete the registration form below.</p>
    </div>

    <div class="form-card">

        <h2 class="form-title">Online Registration Form</h2>

        <?php if ($success): ?>

            <div class="success">
                <h2>✓ Registration Successful!</h2>
                <p>Your details have been submitted successfully.</p>
            </div>

            <h3>Registration Details</h3>

            <div class="result">
                <strong>Full Name:</strong>
                <?= clean($data['name']) ?>
            </div>

            <div class="result">
                <strong>Email:</strong>
                <?= clean($data['email']) ?>
            </div>

            <div class="result">
                <strong>Phone Number:</strong>
                <?= clean($data['phone']) ?>
            </div>

            <div class="result">
                <strong>Gender:</strong>
                <?= clean($data['gender']) ?>
            </div>

            <div class="result">
                <strong>Date of Birth:</strong>
                <?= clean($data['dob']) ?>
            </div>

            <div class="result">
                <strong>Course/Department:</strong>
                <?= clean($data['course']) ?>
            </div>

            <div class="result">
                <strong>Address:</strong><br>
                <?= nl2br(clean($data['address'])) ?>
            </div>

            <a href="index.php" class="new-btn">
                Register Another Student
            </a>

        <?php else: ?>

            <?php if (isset($errors['general'])): ?>
                <p class="error">
                    <?= clean($errors['general']) ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="">

                <input type="hidden" name="token"
                       value="<?= clean($_SESSION['token']) ?>">

                <div class="form-group">
                    <label for="name">Full Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name"
                           placeholder="Enter your full name"
                           value="<?= clean($data['name']) ?>" required>
                    <span class="error"><?= $errors['name'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email"
                           placeholder="Enter your email address"
                           value="<?= clean($data['email']) ?>" required>
                    <span class="error"><?= $errors['email'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone"
                           placeholder="Enter your phone number"
                           value="<?= clean($data['phone']) ?>" required>
                    <span class="error"><?= $errors['phone'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="gender">Gender <span class="required">*</span></label>
                    <select id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?= $data['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $data['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= $data['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                        <option value="Prefer not to say" <?= $data['gender'] == 'Prefer not to say' ? 'selected' : '' ?>>Prefer not to say</option>
                    </select>
                    <span class="error"><?= $errors['gender'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth <span class="required">*</span></label>
                    <input type="date" id="dob" name="dob"
                           max="<?= date('Y-m-d') ?>"
                           value="<?= clean($data['dob']) ?>" required>
                    <span class="error"><?= $errors['dob'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="course">Course/Department <span class="required">*</span></label>
                    <input type="text" id="course" name="course"
                           placeholder="Enter your course or department"
                           value="<?= clean($data['course']) ?>" required>
                    <span class="error"><?= $errors['course'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="address">Address <span class="required">*</span></label>
                    <textarea id="address" name="address"
                              placeholder="Enter your complete address"
                              required><?= clean($data['address']) ?></textarea>
                    <span class="error"><?= $errors['address'] ?? '' ?></span>
                </div>

                <button type="submit" class="submit-btn">
                    Submit Registration →
                </button>

            </form>

        <?php endif; ?>

    </div>

    <div class="footer">
        <p>Online Registration Form | PHP Web Technology Lab</p>
        <p>© <?= date('Y') ?> All Rights Reserved</p>
    </div>

</div>

</body>
</html>
