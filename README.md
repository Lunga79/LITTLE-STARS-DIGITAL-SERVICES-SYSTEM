# Little Stars Preschool Digital Services System

## Project Description

The Little Stars Preschool Digital Services System is a web-based application developed to support the online services and administrative activities of Little Stars Preschool.

The system provides a platform where parents can apply for student admission, visitors can view school information and events, and prospective employees can apply for available job opportunities. It also provides an administrative section for managing website content.

The application was developed using PHP, MySQL, HTML, CSS, and JavaScript.

## Problem Statement

Little Stars Preschool requires an organised way to manage its public information, enrollment applications and employment application processes. When these activities are handled through separate communication channels and administrative procedures, accessing information, submitting applications, managing supporting documents and communicating with applicants can become fragmented and inefficient.

Parents and guardians need a convenient way to access school information and submit enrollment applications with the required payment receipts. Individuals seeking employment also need access to available vacancies and a means of submitting their applications and supporting documents. Meanwhile, the school administration needs to maintain website content, manage vacancies, receive notifications about submitted applications and acknowledge applicants without handling each communication process separately.

The Little Stars Preschool Digital Services System was developed to address these challenges by providing a centralised web-based platform for publishing school information, managing website content, receiving enrollment and employment applications, handling uploaded documents and automating application-related email notifications and acknowledgements.

## Main Features

### Public Website
- Home page with website navigation.
- About page containing school information.
- Gallery for displaying school photographs.
- School calendar for publishing events.
- Careers page for displaying available vacancies.

### Student Admission
- Online admission application form.
- Collection of parent and child information.
- Upload of proof-of-payment documents.
- Storage of admission applications in the database.
- Automatic email notifications to the administrator and applicant.

### Employment Applications
- Display of available job opportunities.
- Online employment application form.
- Upload of CVs, identification documents, and certificates.
- Storage of employment application records.
- Automatic email notifications with supporting application documents.

### Administrative Section
- Administrator login and logout.
- Administrative dashboard.
- Adding, editing, updating, and deleting job postings.
- Adding, editing, updating, and deleting calendar events.
- Uploading and deleting gallery images.

## Technologies Used
- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- PHPMailer
- Gmail SMTP
- Apache
- XAMPP

## Database

The application uses a MySQL database named `preschool`. The database contains the following tables: `admin`, `calendar`, `gallery`, `jobs`, `applications`, and `job_applications`.

The database connection is configured in `config/config.php`.

## Installation

1. Install XAMPP on your computer.
2. Clone or download this repository.
3. Copy the project folder into the XAMPP `htdocs` directory.
4. Start Apache and MySQL from the XAMPP Control Panel.
5. Open phpMyAdmin in your browser.
6. Create a database named `preschool`.
7. Import the project's SQL database file.
8. Open `config/config.php` and configure the database connection details.
9. Configure the Gmail SMTP credentials using the `GMAIL_APP_PASSWORD` environment variable.
10. Ensure that the `uploads` and `job_uploads` directories exist and are writable.

Open the following address in your browser:

`http://localhost/Little-Stars/`

## Email Configuration

The application uses PHPMailer to send emails through Gmail SMTP. A Gmail App Password is required for SMTP authentication. Email credentials should be stored securely and should never be uploaded to GitHub.

## Security

The administrative section uses PHP sessions to restrict access to authorised users. The application also uses file uploads and database operations to process admission and employment applications.

Additional security measures, including stronger password protection, CSRF protection, and improved access controls, can be implemented in future versions.

## Future Improvements

Possible future improvements include:
- Parent and guardian accounts.
- Student records management.
- Staff management.
- Attendance management.
- School fee management.
- Online payment integration.
- Application status tracking.
- Deployment to a live web server.

## Purpose

This project was developed for educational and practical web development purposes. It demonstrates the use of PHP and MySQL in developing a database-driven web application with online forms, file uploads, email integration, and administrative content management.
