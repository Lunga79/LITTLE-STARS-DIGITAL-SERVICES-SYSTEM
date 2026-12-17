
<?php
require_once "../config/config.php";

$res = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");

$groups = [];

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $category = $row['category'] ?: 'Other Photos';
        $groups[$category][] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Gallery | Little-stars Preschool</title>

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
    border-radius: 5px;
    font-size: 14px;
    font-weight: 600;
}

nav a:hover,
nav a.active {
    background: #EAF1F8;
    color: #17365D;
}

/* INTRODUCTION */

.gallery-intro {
    text-align: center;
    padding: 42px 20px 25px;
}

.gallery-intro span {
    color: #B58A2A;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.gallery-intro h2 {
    color: #17365D;
    font-size: 30px;
    margin: 10px 0;
}

.gallery-intro p {
    color: #64748B;
    max-width: 650px;
    margin: auto;
    line-height: 1.7;
}

/* GALLERY SIZE CONTROL */

.gallery-toolbar {
    max-width: 1250px;
    margin: 10px auto 35px;
    padding: 18px 22px;
    background: white;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.gallery-toolbar label {
    color: #17365D;
    font-size: 14px;
    font-weight: 600;
}

.size-control {
    display: flex;
    align-items: center;
    gap: 15px;
}

.size-control input {
    width: 190px;
    accent-color: #17365D;
    cursor: pointer;
    margin: 0;
}

#sizeValue {
    min-width: 65px;
    color: #64748B;
    font-size: 13px;
}

/* GALLERY CONTENT */

.gallery-content {
    max-width: 1400px;
    margin: auto;
    padding: 0 25px 60px;
}

.gallery-group {
    margin-bottom: 50px;
}

.gallery-group h2 {
    color: #17365D;
    font-size: 23px;
    margin-bottom: 22px;
    padding-bottom: 12px;
    border-bottom: 2px solid #E2E8F0;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
    gap: 25px;
}

.gallery-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #E2E8F0;
    box-shadow: 0 5px 18px rgba(23,54,93,0.07);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.gallery-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(23,54,93,0.12);
}

.gallery-image {
    height: var(--gallery-image-height, 360px);
    background: #E9EEF4;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    cursor: pointer;
}

.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform 0.3s ease;
}

.gallery-card:hover .gallery-image img {
    transform: scale(1.025);
}

.gallery-caption {
    padding: 17px 19px;
}

.gallery-caption h3 {
    color: #17365D;
    font-size: 16px;
    margin: 0 0 7px;
}

.gallery-caption p {
    color: #64748B;
    font-size: 13px;
    line-height: 1.6;
    margin: 0;
}

/* EMPTY GALLERY */

.empty-gallery {
    background: white;
    padding: 50px 20px;
    text-align: center;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    color: #64748B;
}

/* LIGHTBOX */

.lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(10, 20, 35, 0.96);
    padding: 65px 25px 25px;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.lightbox.open {
    display: flex;
}

.lightbox img {
    max-width: 95%;
    max-height: 82vh;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 5px;
}

.lightbox-caption {
    color: white;
    text-align: center;
    margin-top: 15px;
    font-size: 15px;
}

.lightbox-close {
    position: absolute;
    top: 15px;
    right: 30px;
    color: white;
    font-size: 38px;
    background: none;
    border: none;
    cursor: pointer;
    width: auto;
    padding: 5px 12px;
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

@media (max-width: 650px) {

    .site-header {
        padding: 15px 5%;
    }

    .site-header h1 {
        font-size: 20px;
    }

    .gallery-intro h2 {
        font-size: 25px;
    }

    .gallery-toolbar {
        margin: 10px 15px 30px;
        align-items: flex-start;
        flex-direction: column;
    }

    .size-control {
        width: 100%;
    }

    .size-control input {
        flex: 1;
        width: auto;
    }

    .gallery-content {
        padding: 0 15px 40px;
    }

    .gallery-grid {
        grid-template-columns: 1fr;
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
    <a href="gallery.php" class="active">Gallery</a>
    <a href="calendar.php">Calendar</a>
    <a href="careers.php">Careers</a>
    <a href="apply.php">Admissions</a>
</nav>

<section class="gallery-intro">

    <span>Our Memories</span>

    <h2>School Gallery</h2>

    <p>
        Explore special moments, activities, celebrations and memorable
        experiences at Little-stars Preschool.
    </p>

</section>

<?php if (!empty($groups)): ?>

<div class="gallery-toolbar">

    <label for="gallerySize">Adjust image display size</label>

    <div class="size-control">

        <input
            type="range"
            id="gallerySize"
            min="240"
            max="520"
            value="360"
            step="20"
        >

        <span id="sizeValue">360 px</span>

    </div>

</div>

<main class="gallery-content">

    <?php foreach ($groups as $category => $images): ?>

        <section class="gallery-group">

            <h2>
                <?php echo htmlspecialchars($category); ?>
            </h2>

            <div class="gallery-grid">

                <?php foreach ($images as $img): ?>

                    <?php
                    $imageUrl = "../uploads/" . rawurlencode($img['image']);
                    $description = $img['description'] ?? '';
                    ?>

                    <article class="gallery-card">

                        <div
                            class="gallery-image"
                            onclick="openLightbox(
                                <?php echo htmlspecialchars(json_encode($imageUrl), ENT_QUOTES, 'UTF-8'); ?>,
                                <?php echo htmlspecialchars(json_encode($description), ENT_QUOTES, 'UTF-8'); ?>
                            )"
                        >

                            <img
                                src="<?php echo htmlspecialchars($imageUrl); ?>"
                                alt="<?php echo htmlspecialchars($description ?: $category); ?>"
                                loading="lazy"
                            >

                        </div>

                        <div class="gallery-caption">

                            <h3>
                                <?php echo htmlspecialchars($category); ?>
                            </h3>

                            <?php if ($description): ?>

                                <p>
                                    <?php echo htmlspecialchars($description); ?>
                                </p>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endforeach; ?>

</main>

<?php else: ?>

    <div class="gallery-content">
        <div class="empty-gallery">
            <h3>No Photos Available Yet</h3>
            <p>School photos and activities will appear here when uploaded.</p>
        </div>
    </div>

<?php endif; ?>

<!-- FULL IMAGE VIEW -->

<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">

    <button
        class="lightbox-close"
        type="button"
        aria-label="Close image"
        onclick="closeLightbox(event)"
    >&times;</button>

    <img id="lightboxImage" src="" alt="Full-size gallery image">

    <div class="lightbox-caption" id="lightboxCaption"></div>

</div>

<footer>
    &copy; <?php echo date("Y"); ?>
    Little-stars Preschool. All Rights Reserved.
</footer>

<script>

// ADJUST IMAGE SIZE

const gallerySize = document.getElementById("gallerySize");
const sizeValue = document.getElementById("sizeValue");

if (gallerySize) {

    gallerySize.addEventListener("input", function() {

        const size = this.value;

        document.documentElement.style.setProperty(
            "--gallery-image-height",
            size + "px"
        );

        sizeValue.textContent = size + " px";
    });
}

// OPEN FULL IMAGE

function openLightbox(image, caption) {

    document.getElementById("lightboxImage").src = image;
    document.getElementById("lightboxCaption").textContent = caption;

    document.getElementById("lightbox").classList.add("open");

    document.body.style.overflow = "hidden";
}

// CLOSE FULL IMAGE

function closeLightbox(event) {

    if (
        event.target.id === "lightbox" ||
        event.target.classList.contains("lightbox-close")
    ) {

        document.getElementById("lightbox").classList.remove("open");

        document.getElementById("lightboxImage").src = "";

        document.body.style.overflow = "auto";
    }
}

// ESCAPE KEY

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {

        document.getElementById("lightbox").classList.remove("open");

        document.getElementById("lightboxImage").src = "";

        document.body.style.overflow = "auto";
    }
});

</script>

</body>
</html>
