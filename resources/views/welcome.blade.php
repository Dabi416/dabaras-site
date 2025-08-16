<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Resume - John Rey Dabaras</title>
    <style>
        /* Basic Reset */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: #f4f7f8;
            color: #333;
        }

.container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        h1 {
            margin-bottom: 5px;
            font-size: 2.5em;
        }

        h2 {
            margin-top: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
            cursor: pointer;
            user-select: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

.section-content {
            margin-top: 15px;
            display: block;
        }

.collapsed {
            display: none;
        }

        /* Simple icon for collapsible */
.chevron {
            font-size: 1.2em;
            transition: transform 0.3s ease;
        }

.chevron.rotate {
            transform: rotate(90deg);
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 10px;
        }

.contact-info {
            margin-bottom: 25px;
            font-style: italic;
            color: #555;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>John Rey Dabaras</h1>
    <p class="contact-info">
        Baguio City, Cordillera Administrative Region, Philippines | dabarasjrey@gmail.com | +63 9077528664
    </p>

    <h2 onclick="toggleSection('education')">
        Education
        <span id="edu-chevron" class="chevron">&#9654;</span>
    </h2>
    <div id="education" class="section-content collapsed">
        <ul>
            <li>
                <strong>Bachelor of information technology</strong><br />
                DATA CENTER COLLAGE OF THE PHILLIPINES Baguio, 2025 
            </li>
        </ul>
    </div>

    <h2 onclick="toggleSection('experience')">
        Work Experience
        <span id="exp-chevron" class="chevron">&#9654;</span>
    </h2>
    <div id="experience" class="section-content collapsed">
        <ul>
            <li>
                <strong>Software Developer</strong> — ABC Tech Solutions (2018 - Present)<br />
                Developed and maintained web applications using Laravel, Vue.js, and REST APIs.
            </li>
            <li>
                <strong>Intern</strong> — XYZ Corp (Summer 2017)<br />
                Assisted in frontend development and QA testing.
            </li>
        </ul>
    </div>

    <h2 onclick="toggleSection('skills')">
        Skills
        <span id="skills-chevron" class="chevron">&#9654;</span>
    </h2>
    <div id="skills" class="section-content collapsed">
        <ul>
            <li>Laravel, PHP, MySQL</li>
            <li>JavaScript, Vue.js, HTML5, CSS3</li>
            <li>Git, Docker, Linux</li>
        </ul>
    </div>
</div>

<script>
    // Toggle collapsible sections
    function toggleSection(sectionId) {
        const content = document.getElementById(sectionId);
        const chevron = document.getElementById(sectionId.slice(0,3) + '-chevron');

        if (content.classList.contains('collapsed')) {
            content.classList.remove('collapsed');
            chevron.classList.add('rotate');
        } else {
            content.classList.add('collapsed');
            chevron.classList.remove('rotate');
        }
    }
</script>
</body>
</html>