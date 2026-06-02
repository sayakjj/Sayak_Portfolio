<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me - Sayak Nayek</title>

    <link rel="stylesheet" href="about.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>

<body>

    <!-- Animated Background -->
    <div class="background">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <!-- Navbar -->
    <nav>

        <div class="logo">
            SAYAK <span>NAYEK</span>
        </div>

        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html" class="active">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>

    </nav>

    <!-- About Section -->
    <section class="about-section">

        <div class="title">
            <h1>About <span>Me</span></h1>
            <p>Know More About My Journey, Education & Hobbies</p>
        </div>

        <div class="about-container">

            <!-- Personal Info -->
            <div class="about-box">
                <i class="fas fa-user"></i>
                <h2>Personal Info</h2>

                <p><strong>Name:</strong> Sayak Nayek</p>
                <p><strong>Profession:</strong> Full Stack Developer</p>
                <p><strong>Location:</strong> Tamluk, Purba Medinipur</p>
            </div>

            <!-- School -->
            <div class="about-box">
                <i class="fas fa-school"></i>
                <h2>School Education</h2>

                <p>
                    Completed Secondary Education from
                    <strong>Tamluk Hamilton High School</strong>.
                </p>

                <p>
                    Completed Higher Secondary Education from
                    <strong>Tamluk High School</strong>.
                </p>
            </div>

            <!-- College -->
            <div class="about-box">
                <i class="fas fa-graduation-cap"></i>
                <h2>College</h2>

                <p>
                    Pursuing B.Tech from
                    <strong>JIS University</strong>.
                </p>

                <p>
                    Passionate about Web Development,
                    Artificial Intelligence and IoT Applications.
                </p>
            </div>

            <!-- Hobbies -->
            <div class="about-box">
                <i class="fas fa-heart"></i>
                <h2>Hobbies</h2>

                <ul>
                    <li>🎧 Listening to Podcasts</li>
                    <li>🍳 Cooking</li>
                    <li>💻 Coding</li>
                    <li>🎮 Gaming</li>
                    <li>📸 Creative Designing</li>
                </ul>
            </div>

            <!-- Skills -->
            <div class="about-box" id="skills">
                <i class="fas fa-code"></i>
                <h2>Skills</h2>

                <div class="skill">
                    <span>HTML</span>
                    <div class="bar"><div class="fill html"></div></div>
                </div>

                <div class="skill">
                    <span>CSS</span>
                    <div class="bar"><div class="fill css"></div></div>
                </div>

                <div class="skill">
                    <span>PHP</span>
                    <div class="bar"><div class="fill php"></div></div>
                </div>

                <div class="skill">
                    <span>JavaScript</span>
                    <div class="bar"><div class="fill js"></div></div>
                </div>

                <div class="skill">
                    <span>MySQL</span>
                    <div class="bar"><div class="fill mysql"></div></div>
                </div>

                <div class="skill">
                    <span>Bootstrap</span>
                    <div class="bar"><div class="fill bootstrap"></div></div>
                </div>
            </div>

            <!-- Dream -->
            <div class="about-box">
                <i class="fas fa-rocket"></i>
                <h2>My Dream</h2>

                <p>
                    To become a successful Full Stack Developer
                    and build innovative AI-powered applications
                    with modern UI/UX experiences.
                </p>
            </div>

        </div>

    </section>

</body>
</html>