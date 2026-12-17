
<?php
require_once __DIR__ . '/../config/config.php';

require '../vendor/phpmailer/src/PHPMailer.php';
require '../vendor/phpmailer/src/SMTP.php';
require '../vendor/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$success = "";
$error = "";

if (isset($_POST['apply'])) {

    $parent = trim($_POST['parent_name']);
    $email = trim($_POST['parent_email']);
    $phone = trim($_POST['parent_phone']);
    $child = trim($_POST['child_name']);
    $age = (int) $_POST['child_age'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (
        isset($_FILES['receipt']) &&
        $_FILES['receipt']['error'] === UPLOAD_ERR_OK
    ) {

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'application/pdf'
        ];

        $fileType = mime_content_type($_FILES['receipt']['tmp_name']);

        if (!in_array($fileType, $allowedTypes, true)) {

            $error = "Please upload a JPG, PNG or PDF receipt.";

        } else {

            $extension = strtolower(
                pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION)
            );

            $receipt = uniqid('receipt_', true) . '.' . $extension;
            $uploadPath = __DIR__ . '/../uploads/' . $receipt;

            if (move_uploaded_file(
                $_FILES['receipt']['tmp_name'],
                $uploadPath
            )) {

                $stmt = $conn->prepare(
                    "INSERT INTO applications
                    (parent_name, parent_email, parent_phone,
                    child_name, child_age, receipt)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                if (!$stmt) {

                    $error = "The application could not be processed. Please try again.";

                    if (file_exists($uploadPath)) {
                        unlink($uploadPath);
                    }

                } else {

                    $stmt->bind_param(
                        "ssssis",
                        $parent,
                        $email,
                        $phone,
                        $child,
                        $age,
                        $receipt
                    );

                    if ($stmt->execute()) {

                        $adminSent = false;
                        $applicantSent = false;

                        $safeParent = htmlspecialchars(
                            $parent,
                            ENT_QUOTES | ENT_SUBSTITUTE,
                            'UTF-8'
                        );

                        $safeChild = htmlspecialchars(
                            $child,
                            ENT_QUOTES | ENT_SUBSTITUTE,
                            'UTF-8'
                        );

                        $mail = new PHPMailer(true);

                        // SMTP CONFIGURATION
                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com';
                        $mail->SMTPAuth = true;
                        $mail->Username = 'jojololuhlata@gmail.com';
                        $mail->Password = trim(
                            (string) getenv('GMAIL_APP_PASSWORD')
                        );
                        $mail->SMTPSecure = 'tls';
                        $mail->Port = 587;
                        $mail->CharSet = 'UTF-8';

                        $mail->setFrom(
                            'jojololuhlata@gmail.com',
                            'Little Stars Preschool'
                        );

                        // ADMINISTRATOR NOTIFICATION
                        try {

                            $mail->clearAddresses();
                            $mail->addAddress('jojololuhlata@gmail.com');

                            $mail->isHTML(false);
                            $mail->Subject = 'New Admission Application';

                            $mail->Body =
                                "A new admission application has been submitted.\n\n" .
                                "Parent: $parent\n" .
                                "Email: $email\n" .
                                "Phone: $phone\n" .
                                "Child: $child\n" .
                                "Age: $age\n";

                            $mail->send();
                            $adminSent = true;

                        } catch (Exception $e) {

                            error_log(
                                "Admin email failed: " . $mail->ErrorInfo
                            );

                        }

                        // AUTOMATIC APPLICANT CONFIRMATION
                        try {

                            $mail->clearAddresses();
                            $mail->clearAttachments();

                            $mail->addAddress($email, $parent);

                            $mail->isHTML(true);

                            $mail->Subject =
                                'Application Received - Little Stars Preschool';

                            $mail->Body = "
                            <div style='font-family: Arial, sans-serif;
                                        max-width: 600px;
                                        margin: auto;
                                        color: #334155;
                                        line-height: 1.7;
                                        border: 1px solid #E2E8F0;'>

                                <div style='background: #17365D;
                                            padding: 25px;
                                            text-align: center;'>
                                    <h2 style='color: white; margin: 0;'>
                                        Little Stars Preschool
                                    </h2>
                                </div>

                                <div style='padding: 30px;'>

                                    <h2 style='color: #17365D;'>
                                        Application Received
                                    </h2>

                                    <p>Dear $safeParent,</p>

                                    <p>
                                        Thank you for submitting an admission
                                        application to Little Stars Preschool.
                                    </p>

                                    <p>
                                        We are pleased to confirm that we have
                                        successfully received your application
                                        for <strong>$safeChild</strong>.
                                    </p>

                                    <p>
                                        Our admissions team will review your
                                        application and contact you regarding
                                        the next steps.
                                    </p>

                                    <p>
                                        Please keep your proof of payment
                                        for your records.
                                    </p>

                                    <p>
                                        Thank you for considering
                                        Little Stars Preschool.
                                    </p>

                                    <p>
                                        Kind regards,<br>
                                        <strong>Admissions Team</strong><br>
                                        Little Stars Preschool
                                    </p>

                                </div>

                                <div style='background: #F1F5F9;
                                            padding: 15px;
                                            text-align: center;
                                            font-size: 12px;
                                            color: #64748B;'>
                                    &copy; " . date('Y') . "
                                    Little Stars Preschool.
                                    All Rights Reserved.
                                </div>

                            </div>
                            ";

                            $mail->AltBody =
                                "Dear $parent,\n\n" .
                                "Thank you for submitting an admission application " .
                                "to Little Stars Preschool.\n\n" .
                                "We confirm that we have successfully received " .
                                "your application for $child.\n\n" .
                                "Our admissions team will review your application " .
                                "and contact you regarding the next steps.\n\n" .
                                "Kind regards,\n" .
                                "Admissions Team\n" .
                                "Little Stars Preschool";

                            $mail->send();
                            $applicantSent = true;

                        } catch (Exception $e) {

                            error_log(
                                "Applicant confirmation email failed: " .
                                $mail->ErrorInfo
                            );

                        }

                        // APPLICATION RESULT
                        if ($adminSent && $applicantSent) {

                            $success = "Your application has been submitted successfully. A confirmation email has been sent to your email address.";

                        } elseif ($applicantSent) {

                            $success = "Your application was received and a confirmation email was sent. The administrator notification could not be sent.";

                        } elseif ($adminSent) {

                            $success = "Your application was received, but the confirmation email could not be sent. Please contact the school.";

                        } else {

                            $success = "Your application was saved, but the email notifications could not be sent.";

                        }

                    } else {

                        $error = "Your application could not be saved. Please try again.";

                        if (file_exists($uploadPath)) {
                            unlink($uploadPath);
                        }
                    }

                    $stmt->close();
                }

            } else {

                $error = "The receipt could not be uploaded. Please try again.";

            }
        }

    } else {

        $error = "Please select a valid proof-of-payment file.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admissions | Little-stars Preschool</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #F5F7FA;
            color: #334155;
            line-height: 1.6;
        }

        /* HEADER */

        .admission-header {
            background: #17365D;
            color: white;
            padding: 24px 20px;
            text-align: center;
        }

        .admission-header h1 {
            color: white;
            margin: 0;
            font-size: 29px;
            font-weight: 700;
        }

        /* NAVIGATION */

        .admission-nav {
            background: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
            padding: 12px 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .admission-nav a {
            color: #263B50;
            text-decoration: none;
            padding: 10px 17px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
        }

        .admission-nav a:hover,
        .admission-nav a.active {
            background: #EAF1F8;
            color: #17365D;
        }

        /* INTRODUCTION */

        .admission-intro {
            text-align: center;
            padding: 45px 20px 25px;
        }

        .admission-intro .eyebrow {
            color: #B58A2A;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .admission-intro h2 {
            color: #17365D;
            font-size: 32px;
            margin: 8px 0;
        }

        .admission-intro p {
            color: #64748B;
            max-width: 650px;
            margin: auto;
            font-size: 15px;
        }

        /* APPLICATION FORM */

        .admission-wrapper {
            width: 92%;
            max-width: 850px;
            margin: 20px auto 65px;
        }

        .admission-card {
            background: #FFFFFF;
            padding: 40px;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(23,54,93,0.07);
        }

        /* FORM SECTIONS */

        .form-section {
            margin-bottom: 35px;
        }

        .form-section h3 {
            color: #17365D;
            font-size: 18px;
            margin: 0 0 22px;
            padding-bottom: 12px;
            border-bottom: 1px solid #E5EAF0;
        }

        .section-number {
            display: inline-flex;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            background: #EAF1F8;
            color: #17365D;
            border-radius: 50%;
            margin-right: 9px;
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            background: #FFFFFF;
            color: #334155;
            font-size: 14px;
            margin: 0;
            outline: none;
        }

        .form-group input:focus {
            border-color: #315B82;
            box-shadow: 0 0 0 3px rgba(49,91,130,0.12);
        }

        /* FILE UPLOAD */

        .upload-description {
            color: #64748B;
            font-size: 13px;
            margin: -10px 0 18px;
        }

        .form-group input[type="file"] {
            background: #F8FAFC;
            padding: 12px;
        }

        /* FEEDBACK MESSAGES */

        .message {
            padding: 14px 18px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .success-message {
            background: #E8F5EC;
            border: 1px solid #B7DEC2;
            color: #25643A;
        }

        .error-message {
            background: #FCECEC;
            border: 1px solid #F1C1C1;
            color: #A12D2D;
        }

        /* SUBMIT BUTTON */

        .submit-area {
            border-top: 1px solid #E5EAF0;
            padding-top: 25px;
            text-align: right;
        }

        .submit-button {
            background: #17365D;
            color: #FFFFFF;
            border: none;
            border-radius: 6px;
            padding: 14px 32px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .submit-button:hover {
            background: #315B82;
        }

        /* FOOTER */

        .admission-footer {
            background: #17365D;
            color: #FFFFFF;
            text-align: center;
            padding: 23px 15px;
            font-size: 13px;
        }

        /* MOBILE RESPONSIVENESS */

        @media (max-width: 650px) {

            .admission-card {
                padding: 24px 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .admission-intro h2 {
                font-size: 26px;
            }

            .admission-header h1 {
                font-size: 23px;
            }

            .submit-area {
                text-align: center;
            }

            .submit-button {
                width: 100%;
            }

            .admission-nav a {
                padding: 9px 11px;
                font-size: 13px;
            }
        }

    </style>

</head>

<body>

<header class="admission-header">
    <h1>Little-stars Preschool</h1>
</header>

<nav class="admission-nav">

    <a href="../index.php">Home</a>
    <a href="about.php">About</a>
    <a href="gallery.php">Gallery</a>
    <a href="calendar.php">Calendar</a>
    <a href="careers.php">Careers</a>
    <a href="apply.php" class="active">Apply</a>

</nav>

<section class="admission-intro">

    <span class="eyebrow">Admissions</span>

    <h2>Apply for Admission</h2>

    <p>
        Give your child a strong foundation for a bright future.
        Complete the application form below to begin the admission process.
    </p>

</section>

<main class="admission-wrapper">

    <div class="admission-card">

        <?php if ($success): ?>
            <div class="message success-message">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <section class="form-section">

                <h3>
                    <span class="section-number">01</span>
                    Parent / Guardian Information
                </h3>

                <div class="form-grid">

                    <div class="form-group">

                        <label for="parent_name">Parent's Full Name</label>

                        <input
                            type="text"
                            id="parent_name"
                            name="parent_name"
                            placeholder="Enter parent's full name"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="parent_email">Email Address</label>

                        <input
                            type="email"
                            id="parent_email"
                            name="parent_email"
                            placeholder="Enter email address"
                            required
                        >

                    </div>

                    <div class="form-group full-width">

                        <label for="parent_phone">Phone Number</label>

                        <input
                            type="text"
                            id="parent_phone"
                            name="parent_phone"
                            placeholder="Enter contact number"
                            required
                        >

                    </div>

                </div>

            </section>

            <section class="form-section">

                <h3>
                    <span class="section-number">02</span>
                    Child Information
                </h3>

                <div class="form-grid">

                    <div class="form-group">

                        <label for="child_name">Child's Full Name</label>

                        <input
                            type="text"
                            id="child_name"
                            name="child_name"
                            placeholder="Enter child's full name"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="child_age">Child's Age</label>

                        <input
                            type="number"
                            id="child_age"
                            name="child_age"
                            placeholder="Enter child's age"
                            min="1"
                            required
                        >

                    </div>

                </div>

            </section>

            <section class="form-section">

                <h3>
                    <span class="section-number">03</span>
                    Proof of Payment
                </h3>

                <p class="upload-description">
                    Upload your payment receipt in JPG, JPEG, PNG or PDF format.
                </p>

                <div class="form-group">

                    <label for="receipt">Payment Receipt</label>

                    <input
                        type="file"
                        id="receipt"
                        name="receipt"
                        accept=".jpg,.jpeg,.png,.pdf"
                        required
                    >

                </div>

            </section>

            <div class="submit-area">

                <button
                    type="submit"
                    name="apply"
                    class="submit-button"
                >
                    Submit Application
                </button>

            </div>

        </form>

    </div>

</main>

<footer class="admission-footer">

    &copy; <?php echo date("Y"); ?>
    Little-stars Preschool. All Rights Reserved.

</footer>

</body>
</html>
