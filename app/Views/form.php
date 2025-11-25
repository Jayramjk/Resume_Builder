<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resume Builder</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/ResumeBuilder/bootstrap/css/bootstrap.min.css">

    <style>
        body {
            background: #f5f7fa;
        }
        .container-box {
            max-width: 900px;
            margin: 30px auto;
        }
        h1 {
            font-weight: 800;
            margin-bottom: 25px;
            text-align: center;
        }
        .section-title {
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 22px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 6px;
        }
        .deleteProject, .deleteBullet, .deleteEdu, .deleteSkill {
            padding: 4px 10px !important;
        }
    </style>
</head>

<body>

<div class="container container-box">
    <h1>Resume Builder</h1>

    <form action="/ResumeBuilder/app/Views/preview.php" method="POST" id="resumeForm">

        <!-- PERSONAL DETAILS -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="section-title">Personal Details</div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <input class="form-control" name="first_name" placeholder="First Name" required>
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" name="last_name" placeholder="Last Name" required>
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" name="phone" placeholder="Phone Number" required>
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" name="email" placeholder="Email" required>
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" name="github" placeholder="GitHub (optional)">
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" name="linkedin" placeholder="LinkedIn (optional)">
                    </div>
                    <div class="col-md-12">
                        <input class="form-control" name="location" placeholder="Location" required>
                    </div>
                </div>
            </div>
        </div>


        <!-- EXECUTIVE SUMMARY -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="section-title">Executive Summary</div>
                <textarea class="form-control" name="summary" rows="3" placeholder="Role description"></textarea>
            </div>
        </div>


        <!-- PROJECTS -->
        <div class="card mb-4">
            <div class="card-body">

                <div class="section-title">Projects</div>

                <div id="projects">
                    <div class="project border p-3 rounded mb-3">

                        <input class="form-control mb-2" name="projects[0][title]" placeholder="Project Title">

                        <input class="form-control mb-2" name="projects[0][link]" placeholder="Project Link (optional)">

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input class="form-control" name="projects[0][duration]" placeholder="Duration">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input class="form-control" name="projects[0][impact]" placeholder="Impact">
                            </div>
                        </div>

                        <!-- BULLET POINTS -->
                        <div class="bullets" data-project="0">
                            <div class="bullet d-flex gap-2 mb-2">
                                <input class="form-control" name="projects[0][bullets][]" placeholder="Bullet point">
                                <button type="button" class="deleteBullet btn btn-danger btn-sm">X</button>
                            </div>
                        </div>

                        <button type="button" class="addBullet btn btn-secondary btn-sm mb-2" data-project="0">
                            Add Bullet Point
                        </button>

                        <button type="button" class="deleteProject btn btn-danger btn-sm mt-2">
                            Delete Project
                        </button>

                    </div>
                </div>

                <button type="button" id="addProject" class="btn btn-primary mt-2">
                    Add Project
                </button>
            </div>
        </div>


        <!-- TECHNICAL SKILLS -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="section-title">Technical Skills</div>

                <div id="skills">
                    <div class="skill border p-3 rounded mb-3 d-flex gap-2">
                        <input class="form-control" name="skills[0][category]" placeholder="Category (Backend)">
                        <input class="form-control" name="skills[0][items]" placeholder="Items (Python, Java)">
                    </div>
                </div>

                <button type="button" id="addSkill" class="btn btn-primary mt-2">Add Skill</button>
            </div>
        </div>


        <!-- EDUCATION -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="section-title">Education</div>

                <div id="educations">
                    <div class="education border p-3 rounded mb-3">
                        <input class="form-control mb-2" name="education[0][college]" placeholder="College Name">
                        <input class="form-control mb-2" name="education[0][course]" placeholder="Course Name">
                        <input class="form-control" name="education[0][duration]" placeholder="Duration">
                    </div>
                </div>

                <button type="button" id="addEdu" class="btn btn-primary mt-2">Add Education</button>
            </div>
        </div>


        <!-- ACTION BUTTONS -->
        <div class="text-center mb-5">
            <button type="submit" class="btn btn-success btn-lg me-2">Preview</button>
            <button type="button" id="downloadBtn" class="btn btn-dark btn-lg">Download PDF</button>
        </div>

    </form>

</div>

<script src="/ResumeBuilder/public/js/app.js"></script>
<script src="/ResumeBuilder/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
