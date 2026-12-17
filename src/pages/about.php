
<?php require_once "../config/config.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Little-stars Preschool</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #F5F7FA;
            color: #344256;
            line-height: 1.7;
        }

        /* HEADER */
        header {
            background: #17365D;
            color: white;
            padding: 24px 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
        }

        /* NAVIGATION */
        nav {
            background: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 12px 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        nav a {
            color: #263B50;
            text-decoration: none;
            padding: 10px 17px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 14px;
        }

        nav a:hover {
            background: #EAF1F8;
            color: #17365D;
        }

        /* INTRODUCTION */
        .about-hero {
            background: linear-gradient(120deg, #17365D, #315B82);
            color: white;
            padding: 65px 25px;
            text-align: center;
        }

        .about-hero .eyebrow {
            color: #F2CD76;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 12px;
            font-weight: bold;
        }

        .about-hero h2 {
            color: white;
            font-size: 38px;
            margin: 12px 0;
        }

        .about-hero p {
            max-width: 720px;
            margin: 0 auto;
            color: #E6EDF5;
            font-size: 17px;
        }

        /* MAIN CONTENT */
        .about-content {
            width: 92%;
            max-width: 1150px;
            margin: 55px auto;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .section-heading span {
            color: #B58A2A;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 12px;
            font-weight: bold;
        }

        .section-heading h2 {
            color: #17365D;
            font-size: 29px;
            margin: 8px 0;
        }

        .section-heading p {
            color: #64748B;
            max-width: 650px;
            margin: auto;
        }

        /* INFORMATION CARDS */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .info-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #E5EAF0;
            box-shadow: 0 5px 18px rgba(25, 50, 80, 0.05);
        }

        .info-card .number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background: #EAF1F8;
            color: #17365D;
            border-radius: 10px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .info-card h3 {
            color: #17365D;
            font-size: 21px;
            margin: 5px 0 10px;
        }

        .info-card p {
            color: #64748B;
            margin: 0;
        }

        /* CORE VALUES */
        .values-section {
            background: #EAF1F8;
            padding: 55px 25px;
        }

        .values-container {
            max-width: 1150px;
            margin: auto;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .value-card {
            background: white;
            padding: 25px 15px;
            text-align: center;
            border-radius: 10px;
            border-bottom: 3px solid #E5B84B;
        }

        .value-card h3 {
            color: #17365D;
            font-size: 16px;
            margin: 0;
        }

        /* FACILITIES */
        .facilities {
            max-width: 1150px;
            width: 92%;
            margin: 55px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 18px rgba(25, 50, 80, 0.05);
        }

        .facilities h2 {
            color: #17365D;
            margin-top: 0;
            font-size: 27px;
        }

        .facilities p {
            color: #64748B;
        }

        /* FOOTER */
        footer {
            background: #17365D;
            color: white;
            text-align: center;
            padding: 25px 15px;
        }

        footer p {
            margin: 0;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .about-hero {
                padding: 45px 20px;
            }

            .about-hero h2 {
                font-size: 29px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .values-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .facilities {
                padding: 25px;
            }
        }

        @media (max-width: 420px) {
            .values-grid {
                grid-template-columns: 1fr;
            }

            header h1 {
                font-size: 24px;
            }

            nav a {
                padding: 9px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>About Our Preschool</h1>
</header>

<nav>
    <a href="../index.php">Home</a>
    <a href="about.php">About</a>
    <a href="gallery.php">Gallery</a>
    <a href="calendar.php">Calendar</a>
    <a href="careers.php">Careers</a>
    <a href="apply.php">Apply</a>
</nav>

<section class="about-hero">
    <span class="eyebrow">Little-stars Preschool</span>

    <h2>Growing Bright Futures</h2>

    <p>
        We provide a safe, loving and stimulating environment
        where children can learn, discover, develop and build
        a strong foundation for their future.
    </p>
</section>

<main class="about-content">

    <div class="section-heading">
        <span>Discover Our School</span>
        <h2>Who We Are</h2>

        <p>
            We are committed to supporting the academic,
            social and emotional development of every child.
        </p>
    </div>

    <div class="info-grid">

        <article class="info-card">
            <div class="number">01</div>

            <h3>Our Mission</h3>

            <p>
                Our mission is to nurture confident, creative,
                and independent learners through play-based
                and structured educational programs.
            </p>
        </article>

        <article class="info-card">
            <div class="number">02</div>

            <h3>Our Vision</h3>

            <p>
                To build a strong educational foundation
                that prepares children for primary school
                and lifelong success.
            </p>
        </article>

    </div>

</main>

<section class="values-section">

    <div class="values-container">

        <div class="section-heading">
            <span>What Guides Us</span>
            <h2>Our Core Values</h2>

            <p>
                The principles that shape our learning
                environment and relationships with families.
            </p>
        </div>

        <div class="values-grid">

            <div class="value-card">
                <h3>Safety and Care</h3>
            </div>

            <div class="value-card">
                <h3>Respect and Kindness</h3>
            </div>

            <div class="value-card">
                <h3>Creativity and Curiosity</h3>
            </div>

            <div class="value-card">
                <h3>Parent Partnership</h3>
            </div>

        </div>

    </div>

</section>

<section class="facilities">

    <h2>Our Facilities</h2>

    <p>
        Our preschool offers modern classrooms, a safe
        outdoor playground, learning materials, and
        qualified educators dedicated to early childhood
        development.
    </p>

</section>

<footer>
    <p>
        &copy; <?php echo date("Y"); ?>
        Little-stars Preschool. All Rights Reserved.
    </p>
</footer>

</body>
</html>
