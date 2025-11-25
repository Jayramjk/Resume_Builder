<?php 
$data = $_SESSION['resume_data'] ?? [];

// Helper: convert long URL → short clean clickable text
function short_link($url) {
    if (!$url) return "";
    $clean = preg_replace('#^https?://#', '', trim($url));
    $clean = preg_replace('#^www\.#', '', $clean);
    return rtrim($clean, '/');
}

// Helper: convert text lines → bullet points
function nl2li($text){
    $lines = array_filter(array_map('trim', preg_split('/\r?\n/', $text)));
    $out = '';
    foreach($lines as $l) $out .= "<li>" . htmlspecialchars($l) . "</li>";
    return $out;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Resume Preview — Professional Theme</title>
<link rel="stylesheet" href="/ResumeBuilder/public/css/preview_style.css">
<style>
    body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

.resume-container {
    width: 100%;
    padding: 5px 7px;
    line-height: 1.5;
}

/* NAME */
h1 {
    text-align: center;
    font-size: 32px;
    font-weight: 800;
    margin: 0 0 6px 0;   /* DOMPDF SAFE */
}

/* CONTACT */
.location {
    font-size: 16px;
}

.contact {
    text-align: center;
    font-weight: 600;
    font-size: 14px;
    margin: 4px 0 10px 0;
}

.contact a {
    color: #333;
    text-decoration: none;
}

/* HEADING FIX (most important part) */
h2 {
    font-size: 20px;
    font-weight: 800;
    background: #f2f2f2;
    padding: 5px 0 5px 8px;
    border-left: 4px solid #000;

    margin-top: 10px;     /* FIXED */
    margin-bottom: 1px;   /* ONLY ONE SMALL GAP */
}

/* FORCE only one line gap after h2 */
h2 + * {
    margin-top: 6px !important;
}

/* PROJECT TITLE */
h3.project-title {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 4px;
}

.project-link {
    font-size: 13px;
    color: #0047b3;
    margin-bottom: 6px;
}

ul {
    margin-left: 18px;
    margin-top: 4px;
}

.skills-table {
    margin-top: 6px;
}

.skill-row {
    margin-bottom: 3px;
}

.skill-label {
    width: 170px;
    font-weight: bold;
    display: inline-block;
}

.colon {
    width: 18px;
    text-align: center;
    display: inline-block;
    font-weight: bold;
}

.skill-items {
    display: inline-block;
    width: auto;
}
.contact span::after {
    content: "|";
    margin-left: 18px;
    color: #666;
}

/* Remove "|" after the last item */
.contact span:last-child::after {
    content: "";
}

</style>
</head>
<body>

<div class="resume-container">

    <!-- HEADER -->
    <div class="header">
        <h1><?= htmlspecialchars($data['first_name'] . ' ' . $data['last_name']); ?></h1>

        <div class="contact">
            <span><?php echo $data['email']; ?></span>
            <span><?php echo $data['phone']; ?></span>
            <?php if (!empty($data['github'])): ?>
                <span>
                    <a href="<?= htmlspecialchars($data['github']) ?>" target="_blank">
                        github_Link
                    </a>
                </span>
            <?php endif; ?>



            <?php if (!empty($data['linkedin'])): ?>
                <span>
                    <a href="<?= htmlspecialchars($data['linkedin']) ?>" target="_blank">
                        linkedin_Link
                    </a>
                </span>
            <?php endif; ?>


            <span><?php echo $data['location']; ?></span>
        </div>

    </div>

    

    <!-- EXEC SUMMARY -->
    <section>
        <h2>Executive Summary</h2>
        <p><?= nl2br(htmlspecialchars($data['summary'])); ?></p>
    </section>

    <!-- PROJECTS -->
    <section>
    <h2>Projects</h2>

    <?php if (!empty($data['projects'])): ?>
        <?php foreach ($data['projects'] as $project): ?>

            <div class="project">

                <!-- PROJECT TITLE + DURATION IN SAME LINE -->
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <h3 class="project-title" style="margin:0;">
                        <?= htmlspecialchars($project['title']); ?>
                    </h3>

                    <?php if (!empty($project['duration'])): ?>
                        <span style="font-weight:600; color:#444;">
                            <?= htmlspecialchars($project['duration']); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Link -->
                <?php if (!empty($project['link'])): ?>
                    <div class="project-link">
                        <a href="<?= htmlspecialchars($project['link']); ?>" target="_blank" style="color:inherit; text-decoration:none;">
                            <?= htmlspecialchars(short_link($project['link'])); ?>
                        </a>
                    </div>
                <?php endif; ?>


                <!-- IMPACT -->
                <?php if (!empty($project['impact'])): ?>
                    <p><strong>Impact:</strong> <?= htmlspecialchars($project['impact']); ?></p>
                <?php endif; ?>

                <!-- BULLETS -->
                <?php if (!empty($project['bullets'])): ?>
                    <ul>
                        <?php foreach ($project['bullets'] as $bullet): ?>
                            <?php if (trim($bullet) != ""): ?>
                                <li><?= htmlspecialchars($bullet); ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

            </div>

        <?php endforeach; ?>
    <?php endif; ?>
</section>



    <!-- TECHNICAL SKILLS -->
    <?php if (!empty($data['skills'])): ?>
    <section>
            <h2>Technical Skills</h2>

            <?php foreach ($data['skills'] as $skill): ?>
                <div class="skill-row">
                    <div class="skill-label">
                        <?= htmlspecialchars($skill['category']); ?>
                    </div>
                    <div class="colon">:</div>
                    <div class="skill-items">
                        <?= htmlspecialchars($skill['items']); ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </section>
    <?php endif; ?>




    <!-- EDUCATION -->
    <section>
        <h2>Education</h2>
        <?php foreach ($data['education'] as $edu): ?>
            <p>
                <strong><?= htmlspecialchars($edu['course']); ?></strong>
                <?= htmlspecialchars($edu['college']); ?><br>
                <?= htmlspecialchars($edu['duration']); ?>
            </p>
        <?php endforeach; ?>
    </section>

    



</div>

</body>
</html>