
<?php
require_once "../config/config.php";

$result = $conn->query(
    "SELECT * FROM jobs WHERE status='open' ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Careers - Little-stars Preschool</title>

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
        }

        /* HEADER */
        .site-header {
            background: #17365D;
            color: white;
            padding: 16px 7%;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .site-header img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .site-header h1 {
            margin: 0;
            font-size: 25px;
        }

        .site-header p {
            margin: 3px 0 0;
            color: #DCE7F2;
            font-size: 14px;
        }

        /* NAVIGATION */
        nav {
            background: white;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        nav a {
            color: #263B50;
            text-decoration: none;
            padding: 10px 17px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 5px;
        }

        nav a:hover,
        nav a.active {
            background: #EAF1F8;
            color: #17365D;
        }

        /* RECRUITMENT INTRODUCTION */
        .career-intro {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .recruitment-banner {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 28px rgba(23,54,93,0.08);
            border: 1px solid #E2E8F0;
        }

        .recruitment-photo {
            min-height: 390px;
            background: #EAF1F8;
        }

        .recruitment-photo img {
            width: 100%;
            height: 100%;
            min-height: 390px;
            display: block;
            object-fit: cover;
            object-position: center;
        }

        .recruitment-text {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            color: #B58A2A;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .recruitment-text h2 {
            color: #17365D;
            font-size: 32px;
            margin: 12px 0;
        }

        .recruitment-text p {
            color: #64748B;
            font-size: 15px;
            line-height: 1.8;
        }

        .recruitment-note {
            margin-top: 15px;
            padding: 13px 16px;
            background: #F0F5FA;
            border-left: 4px solid #B58A2A;
            color: #334155;
            font-size: 14px;
        }

        /* VACANCIES */
        .vacancies {
            max-width: 1150px;
            margin: 0 auto 60px;
            padding: 0 20px;
        }

        .vacancies-heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .vacancies-heading h2 {
            color: #17365D;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .vacancies-heading p {
            color: #64748B;
            font-size: 14px;
        }

        .job-card {
            background: white;
            padding: 25px 28px;
            margin-bottom: 18px;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            box-shadow: 0 4px 15px rgba(23,54,93,0.04);
        }

        .job-card h3 {
            color: #17365D;
            font-size: 20px;
            margin: 0 0 10px;
        }

        .job-card p {
            color: #64748B;
            line-height: 1.7;
            font-size: 14px;
        }

        .apply-link {
            display: inline-block;
            background: #17365D;
            color: white;
            text-decoration: none;
            padding: 11px 22px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            margin-top: 8px;
        }

        .apply-link:hover {
            background: #315B82;
        }

        .no-jobs {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 9px;
            color: #64748B;
            border: 1px solid #E2E8F0;
        }

        /* FOOTER */
        footer {
            background: #17365D;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        /* MOBILE */
        @media (max-width: 700px) {
            .site-header {
                padding: 15px 5%;
            }

            .site-header h1 {
                font-size: 20px;
            }

            .recruitment-banner {
                grid-template-columns: 1fr;
            }

            .recruitment-photo,
            .recruitment-photo img {
                min-height: 300px;
                max-height: 380px;
            }

            .recruitment-text {
                padding: 28px 22px;
            }

            .recruitment-text h2 {
                font-size: 26px;
            }

            .job-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header class="site-header">
    <img src="../images/emblame.png" alt="Little-stars Preschool emblem">

    <div>
        <h1>Little-stars Preschool</h1>
        <p>Growing Bright Futures</p>
    </div>
</header>

<nav>
    <a href="../index.php">Home</a>
    <a href="about.php">About</a>
    <a href="gallery.php">Gallery</a>
    <a href="calendar.php">Calendar</a>
    <a href="careers.php" class="active">Careers</a>
    <a href="apply.php">Admissions</a>
</nav>

<main>

    <section class="career-intro">

        <div class="recruitment-banner">

            <div class="recruitment-photo">
                <img
                    src="../images/Lunga.jpg"
                    alt="Little-stars Preschool recruitment representative"
                >
            </div>

            <div class="recruitment-text">

                <span class="eyebrow">Career Opportunities</span>

                <h2>Join Our Team</h2>

                <p>
                    At Little-stars Preschool, we believe that dedicated,
                    passionate and caring people make a difference in the
                    lives of young children.
                </p>

                <p>
                    We welcome individuals who are committed to creating
                    a safe, supportive and inspiring learning environment.
                    Explore our available vacancies and take the next step
                    in your career with us.
                </p>

                <div class="recruitment-note">
                    Explore the available opportunities below and submit
                    your application online.
                </div>

            </div>

        </div>

    </section>

    <section class="vacancies">

        <div class="vacancies-heading">
            <h2>Available Job Opportunities</h2>
            <p>Explore our current vacancies and apply for a suitable position.</p>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="job-card">

                    <h3>
                        <?php echo htmlspecialchars($row['title']); ?>
                    </h3>

                    <p>
                        <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                    </p>

                    <a
                        class="apply-link"
                        href="apply-jobs.php?job_id=<?php echo (int)$row['id']; ?>"
                    >
                        Apply Now
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="no-jobs">
                <h3>No Vacancies Available</h3>
                <p>There are currently no open positions. Please check again later.</p>
            </div>

        <?php endif; ?>

    </section>

</main>

<footer>
    &copy; <?php echo date("Y"); ?>
    Little-stars Preschool. All Rights Reserved.
</footer>

</body>
</html>
