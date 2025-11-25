
if (window.projectScriptLoaded) {
    console.warn("Project script already loaded — preventing duplicate execution.");
    throw new Error("Duplicate script load");
}
window.projectScriptLoaded = true;


document.addEventListener('DOMContentLoaded', () => {
let eduIndex = 1;



document.getElementById('projects').addEventListener('click', e => {
if(e.target.classList.contains('remove')) e.target.parentElement.remove();
});


document.getElementById('addEdu').onclick = () => {
const div = document.createElement('div');
div.className = 'education';
div.innerHTML = `
<input name="education[${eduIndex}][college]" placeholder="College">
<input name="education[${eduIndex}][course]" placeholder="Course">
<input name="education[${eduIndex}][duration]" placeholder="Duration">
<button type="button" class="remove">Remove</button>
`;
document.getElementById('educations').appendChild(div);
eduIndex++;
};


document.getElementById('educations').addEventListener('click', e => {
if(e.target.classList.contains('remove')) e.target.parentElement.remove();
});


document.getElementById('downloadBtn').onclick = () => {
const form = document.getElementById('resumeForm');
form.action = '?action=download';
form.submit();
};
});


// =============================
// ADD / DELETE TECHNICAL SKILLS
// =============================

document.addEventListener("DOMContentLoaded", function () {

    let skillIndex = 1;
    const addSkillBtn = document.getElementById("addSkill");
    const skillContainer = document.getElementById("skills");

    addSkillBtn.addEventListener("click", function () {

        const skillDiv = document.createElement("div");
        skillDiv.classList.add("skill-group");

        skillDiv.innerHTML = `
            <input name="skills[${skillIndex}][category]" placeholder="Category (e.g., Backend)" required>
            <input name="skills[${skillIndex}][items]" placeholder="Skills (e.g., Python, Java)" required>
            <button type="button" class="deleteSkill"
                style="background:#d9534f; color:white; border:none; padding:5px 10px; cursor:pointer; margin-left:10px;">
                Delete
            </button>
        `;

        skillContainer.appendChild(skillDiv);

        skillDiv.querySelector(".deleteSkill").addEventListener("click", function () {
            skillDiv.remove();
        });

        skillIndex++;
    });

    // Enable delete on first block
    document.querySelectorAll(".deleteSkill").forEach(btn => {
        btn.addEventListener("click", function () {
            btn.parentElement.remove();
        });
    });
});

let projectIndex = 1;

// ADD PROJECT
document.getElementById("addProject").addEventListener("click", function () {
    const projectsDiv = document.getElementById("projects");

    const html = `
        <div class="project">

            <input name="projects[${projectIndex}][title]" placeholder="Project Title">
            <input name="projects[${projectIndex}][link]" placeholder="Project Link (optional)">
            <input name="projects[${projectIndex}][duration]" placeholder="Duration">
            <input name="projects[${projectIndex}][impact]" placeholder="Impact">

            <div class="bullets" data-project="${projectIndex}">
                <div class="bullet">
                    <input name="projects[${projectIndex}][bullets][]" placeholder="Bullet point">
                    <button type="button" class="deleteBullet">X</button>
                </div>
            </div>

            <button type="button" class="addBullet" data-project="${projectIndex}">Add Bullet Point</button>

            <button type="button" class="deleteProject"
                style="margin-top:8px; background:#d9534f; color:white; border:none; padding:5px 10px;">
                Delete Project
            </button>

        </div>
    `;

    projectsDiv.insertAdjacentHTML("beforeend", html);
    projectIndex++;
});

// ADD BULLET POINT
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("addBullet")) {
        let pid = e.target.dataset.project;
        let bulletBox = document.querySelector(`.bullets[data-project="${pid}"]`);

        bulletBox.insertAdjacentHTML(
            "beforeend",
            `
            <div class="bullet">
                <input name="projects[${pid}][bullets][]" placeholder="Bullet point">
                <button type="button" class="deleteBullet">X</button>
            </div>
            `
        );
    }

    // DELETE BULLET
    if (e.target.classList.contains("deleteBullet")) {
        e.target.parentElement.remove();
    }

    // DELETE PROJECT
    if (e.target.classList.contains("deleteProject")) {
        e.target.parentElement.remove();
    }
});
