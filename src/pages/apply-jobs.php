
<?php
require_once __DIR__ . '/../config/config.php';

require_once __DIR__ . '/../vendor/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/src/SMTP.php';
require_once __DIR__ . '/../vendor/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$success = "";
$error = "";

$job_id = filter_input(INPUT_GET, 'job_id', FILTER_VALIDATE_INT);
$job = null;

if ($job_id) {
    $stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $job = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if ($job && isset($_POST['apply'])) {

    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (
        $fullname === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === ''
    ) {
        $error = "Please provide your full name, a valid email address and phone number.";
    }

    $upload_dir = __DIR__ . '/../job_uploads/';

    if (!$error && !is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            $error = "The document upload directory could not be created.";
        }
    }

    $fileFields = [
        'cv' => 'CV',
        'id_copy' => 'ID',
        'certificate' => 'Certificate'
    ];

    $allowedTypes = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    $uploadedFiles = [];
    $savedFiles = [];

    if (!$error) {

        foreach ($fileFields as $field => $label) {

            if (
                !isset($_FILES[$field]) ||
                $_FILES[$field]['error'] !== UPLOAD_ERR_OK
            ) {
                $error = "Please upload your " . $label . ".";
                break;
            }

            $fileType = mime_content_type($_FILES[$field]['tmp_name']);

            if (!in_array($fileType, $allowedTypes, true)) {
                $error = "Invalid file format for " . $label . ".";
                break;
            }

            $extension = strtolower(
                pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION)
            );

            $filename = uniqid($field . '_', true) . '.' . $extension;
            $destination = $upload_dir . $filename;

            if (!move_uploaded_file($_FILES[$field]['tmp_name'], $destination)) {
                $error = "Could not upload " . $label . ". Please try again.";
                break;
            }

            $uploadedFiles[$field] = $filename;
            $savedFiles[] = $destination;
        }
    }

    // Remove uploaded files if any upload fails.
    if ($error) {
        foreach ($savedFiles as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }
    }

    if (!$error) {

        $cv = $uploadedFiles['cv'];
        $id_copy = $uploadedFiles['id_copy'];
        $certificate = $uploadedFiles['certificate'];

        $stmt = $conn->prepare(
            "INSERT INTO job_applications
            (fullname, email, phone, position, cv, id_copy, certificate)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssssss",
            $fullname,
            $email,
            $phone,
            $job['title'],
            $cv,
            $id_copy,
            $certificate
        );

        if ($stmt->execute()) {

            $adminEmailSent = false;
            $applicantEmailSent = false;

            $mail = new PHPMailer(true);

            try {

                // GMAIL SMTP CONFIGURATION

                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'jojololuhlata@gmail.com';
                $mail->Password = trim((string) getenv('GMAIL_APP_PASSWORD'));
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom(
                    'jojololuhlata@gmail.com',
                    'Little Stars Preschool'
                );

                // 1. SEND APPLICATION NOTIFICATION TO ADMIN

                try {

                    $mail->addAddress('jojololuhlata@gmail.com');

                    $mail->addAttachment($savedFiles[0]);
                    $mail->addAttachment($savedFiles[1]);
                    $mail->addAttachment($savedFiles[2]);

                    $mail->isHTML(true);
                    $mail->Subject = "New Job Application - " . $job['title'];

                    $mail->Body = "
                        <h3>New Job Application Received</h3>

                        <p><strong>Name:</strong> " .
                        htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') . "</p>

                        <p><strong>Email:</strong> " .
                        htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>

                        <p><strong>Phone:</strong> " .
                        htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</p>

                        <p><strong>Position:</strong> " .
                        htmlspecialchars($job['title'], ENT_QUOTES, 'UTF-8') . "</p>

                        <p>The applicant's CV, identification document and academic certificates are attached.</p>
                    ";

                    $mail->AltBody =
                        "New Job Application Received\n\n" .
                        "Name: $fullname\n" .
                        "Email: $email\n" .
                        "Phone: $phone\n" .
                        "Position: " . $job['title'] . "\n\n" .
                        "The applicant's supporting documents are attached.";

                    $mail->send();

                    $adminEmailSent = true;

                } catch (Exception $e) {

                    error_log(
                        "Administrator email error: " . $mail->ErrorInfo
                    );
                }
                // 2. SEND PERSONALIZED EMAIL TO APPLICANT

                try {

                    // Clear administrator's email and attachments.
                    $mail->clearAddresses();
                    $mail->clearAttachments();

                    // Use the applicant's submitted name and email.
                    $mail->addAddress($email, $fullname);

                    $safeFullname = htmlspecialchars(
                        $fullname,
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $safePosition = htmlspecialchars(
                        $job['title'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $mail->isHTML(true);

                    $mail->Subject = "Job Application Received - " . $job['title'];

                    $mail->Body = "
                        <div style='font-family: Arial, Helvetica, sans-serif; line-height: 1.7; color: #334155;'>

                            <h2 style='color: #17365D;'>
                                Little Stars Preschool
                            </h2>

                            <p>Dear <strong>{$safeFullname}</strong>,</p>

                            <p>
                                Thank you for your interest in joining
                                Little Stars Preschool.
                            </p>

                            <p>
                                We confirm that we have successfully received
                                your application for the position of
                                <strong>{$safePosition}</strong>.
                            </p>

                            <p>
                                Your application and supporting documents
                                will be considered during our recruitment process.
                            </p>

                            <h3 style='color: #17365D;'>
                                Important Recruitment Information
                            </h3>

                            <p>
                                Please note that only shortlisted applicants
                                will be contacted within 21 days after the
                                application deadline.
                            </p>

                            <p>
                                If you do not receive communication within
                                this period, please consider your application
                                unsuccessful.
                            </p>

                            <p>
                                Thank you for considering Little Stars Preschool.
                            </p>

                            <p>
                                Kind regards,<br>
                                <strong>Recruitment Team</strong><br>
                                Little Stars Preschool
                            </p>

                        </div>
                    ";

                    $mail->AltBody =
                        "Dear " . $fullname . ",\n\n" .
                        "Thank you for your interest in joining Little Stars Preschool.\n\n" .
                        "We confirm that we have successfully received your application " .
                        "for the position of " . $job['title'] . ".\n\n" .
                        "Your application and supporting documents will be considered " .
                        "during our recruitment process.\n\n" .
                        "IMPORTANT RECRUITMENT INFORMATION\n\n" .
                        "Only shortlisted applicants will be contacted within 21 days " .
                        "after the application deadline. If you do not receive communication " .
                        "within this period, please consider your application unsuccessful.\n\n" .
                        "Thank you for considering Little Stars Preschool.\n\n" .
                        "Kind regards,\n" .
                        "Recruitment Team\n" .
                        "Little Stars Preschool";

                    $mail->send();

                    $applicantEmailSent = true;

                } catch (Exception $e) {

                    error_log(
                        "Applicant confirmation email error: " . $mail->ErrorInfo
                    );
                }
                // 3. DISPLAY SUBMISSION RESULT

                if ($adminEmailSent && $applicantEmailSent) {

                    $success = "Your application has been submitted successfully. A personalized confirmation email has been sent to your email address.";

                } elseif ($applicantEmailSent && !$adminEmailSent) {

                    $success = "Your application was saved successfully and a confirmation email was sent to you. However, the administrator notification could not be sent.";

                } elseif ($adminEmailSent && !$applicantEmailSent) {

                    $success = "Your application was submitted successfully, but the confirmation email could not be sent. Please contact the school if you need confirmation.";

                } else {

                    $success = "Your application was saved successfully, but the email notifications could not be sent.";
                }

            } catch (Exception $e) {

                error_log(
                    "SMTP configuration error: " . $mail->ErrorInfo
                );

                $success = "Your application was saved successfully, but the email notifications could not be sent.";
            }

        } else {

            $error = "Your application could not be saved. Please try again.";

            foreach ($savedFiles as $file) {
                if (file_exists($file)) {
                    unlink($file);
                }
            }
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Careers | Little-stars Preschool</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #F4F6F9;
            color: #334155;
            line-height: 1.6;
        }

        /* HEADER */

        .career-header {
            background: #17365D;
            color: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .career-header img {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 23px;
            font-weight: 700;
            margin: 0;
        }

        .brand-tagline {
            font-size: 13px;
            margin: 2px 0 0;
            color: #DCE7F2;
        }

        /* NAVIGATION */

        .career-nav {
            background: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
            padding: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .career-nav a {
            color: #263B50;
            text-decoration: none;
            padding: 10px 17px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
        }

        .career-nav a:hover,
        .career-nav a.active {
            background: #EAF1F8;
            color: #17365D;
        }

        /* PAGE INTRODUCTION */

        .career-intro {
            text-align: center;
            padding: 42px 20px 25px;
        }

        .career-intro .eyebrow {
            color: #B58A2A;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .career-intro h2 {
            color: #17365D;
            font-size: 30px;
            margin: 8px 0;
        }

        .career-intro p {
            color: #64748B;
            max-width: 650px;
            margin: auto;
            font-size: 15px;
        }

        /* APPLICATION LAYOUT */

        .application-wrapper {
            width: 92%;
            max-width: 850px;
            margin: 20px auto 65px;
        }

        .application-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 38px;
            box-shadow: 0 8px 30px rgba(23,54,93,0.07);
        }

        /* JOB INFORMATION */

        .job-information {
            background: #F0F5FA;
            border-left: 4px solid #B58A2A;
            padding: 17px 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .job-information span {
            color: #64748B;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .job-information h3 {
            color: #17365D;
            font-size: 21px;
            margin: 5px 0 0;
        }

        /* FORM SECTIONS */

        .form-section {
            margin-bottom: 32px;
        }

        .form-section h3 {
            color: #17365D;
            font-size: 18px;
            margin: 0 0 20px;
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
            gap: 20px;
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

        /* DOCUMENT UPLOADS */

        .upload-description {
            color: #64748B;
            font-size: 13px;
            margin: -8px 0 20px;
        }

        .upload-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 7px;
            padding: 15px;
        }

        .upload-box input[type="file"] {
            background: transparent;
            padding: 5px 0;
            border: none;
        }

        /* MESSAGES */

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

        /* SUBMIT */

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
            padding: 14px 34px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .submit-button:hover {
            background: #315B82;
        }

        /* FOOTER */

        .career-footer {
            background: #17365D;
            color: white;
            text-align: center;
            padding: 22px 15px;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 650px) {

            .career-header {
                padding: 16px 5%;
            }

            .brand-name {
                font-size: 19px;
            }

            .application-card {
                padding: 23px 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .career-intro h2 {
                font-size: 25px;
            }

            .career-nav a {
                padding: 9px 11px;
                font-size: 13px;
            }

            .submit-area {
                text-align: center;
            }

            .submit-button {
                width: 100%;
            }
        }

    </style>

</head>

<body>

<header class="career-header">

    <img src="../images/emblame.png" alt="Little-stars Preschool Logo">

    <div>
        <h1 class="brand-name">Little-stars Preschool</h1>
        <p class="brand-tagline">Growing Bright Futures</p>
    </div>

</header>

<nav class="career-nav">

    <a href="../index.php">Home</a>
    <a href="about.php">About</a>
    <a href="gallery.php">Gallery</a>
    <a href="calendar.php">Calendar</a>
    <a href="careers.php" class="active">Careers</a>
    <a href="apply.php">Admissions</a>

</nav>

<section class="career-intro">

    <span class="eyebrow">Join Our Team</span>

    <h2>Job Application</h2>

    <p>
        We welcome passionate and dedicated individuals who want to
        contribute to children's learning and development.
    </p>

</section>

<main class="application-wrapper">

    <?php if (!$job): ?>

        <div class="application-card">
            <h2>Job Opportunity Not Found</h2>
            <p>This job listing may have been removed or is no longer available.</p>
            <a href="careers.php">Return to Careers</a>
        </div>

    <?php else: ?>

        <div class="application-card">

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

            <div class="job-information">

                <span>Applying for position</span>

                <h3>
                    <?php echo htmlspecialchars($job['title']); ?>
                </h3>

            </div>

            <form method="POST" enctype="multipart/form-data">

                <section class="form-section">

                    <h3>
                        <span class="section-number">01</span>
                        Personal Information
                    </h3>

                    <div class="form-grid">

                        <div class="form-group full-width">

                            <label for="fullname">Full Name</label>

                            <input
                                type="text"
                                id="fullname"
                                name="fullname"
                                placeholder="Enter your full name"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="email">Email Address</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Enter your email address"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="phone">Phone Number</label>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                placeholder="Enter your phone number"
                                required
                            >

                        </div>

                    </div>

                </section>

                <section class="form-section">

                    <h3>
                        <span class="section-number">02</span>
                        Supporting Documents
                    </h3>

                    <p class="upload-description">
                        Please attach the documents required for your application.
                        Accepted formats include PDF, Word documents and images.
                    </p>

                    <div class="form-grid">

                        <div class="form-group full-width">

                            <label for="cv">Curriculum Vitae (CV)</label>

                            <div class="upload-box">
                                <input
                                    type="file"
                                    id="cv"
                                    name="cv"
                                    accept=".pdf,.doc,.docx"
                                    required
                                >
                            </div>

                        </div>

                        <div class="form-group full-width">

                            <label for="id_copy">Identification Document</label>

                            <div class="upload-box">
                                <input
                                    type="file"
                                    id="id_copy"
                                    name="id_copy"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    required
                                >
                            </div>

                        </div>

                        <div class="form-group full-width">

                            <label for="certificate">Academic Certificates</label>

                            <div class="upload-box">
                                <input
                                    type="file"
                                    id="certificate"
                                    name="certificate"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    required
                                >
                            </div>

                        </div>

                    </div>

                </section>

                <div class="submit-area">

                    <button
                        type="submit"
                        name="apply"
                        class="submit-button"
                    >
                        Submit Job Application
                    </button>

                </div>

            </form>

        </div>

    <?php endif; ?>

</main>

<footer class="career-footer">

    &copy; <?php echo date("Y"); ?>
    Little-stars Preschool. All Rights Reserved.

</footer>

</body>
</html>
