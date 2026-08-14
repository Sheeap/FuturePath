<?php
session_start();

/* =========================
   DEGREE INFORMATION
========================= */

$degrees = [

    [
        "code" => "BSIS",
        "name" => "Bachelor of Science in Information Systems",
        "icon" => "fa-solid fa-laptop-code",
        "description" => "A program focused on information technology, business processes, systems analysis, database management, and the development of information systems.",
        "skills" => [
            "Programming",
            "Problem Solving",
            "Database Management",
            "Systems Analysis"
        ],
        "color" => "technology"
    ],

    [
        "code" => "BSOM",
        "name" => "Bachelor of Science in Office Management",
        "icon" => "fa-solid fa-briefcase",
        "description" => "A program designed for students interested in office administration, business operations, communication, leadership, and organizational management.",
        "skills" => [
            "Communication",
            "Organization",
            "Leadership",
            "Office Administration"
        ],
        "color" => "business"
    ],

    [
        "code" => "BSAIS",
        "name" => "Bachelor of Science in Accounting Information System",
        "icon" => "fa-solid fa-calculator",
        "description" => "A program that combines accounting knowledge with information systems and technology for managing financial information.",
        "skills" => [
            "Accounting",
            "Mathematics",
            "Financial Analysis",
            "Information Systems"
        ],
        "color" => "accounting"
    ],

    [
        "code" => "BSCA",
        "name" => "Bachelor of Science in Customs Administration",
        "icon" => "fa-solid fa-building-columns",
        "description" => "A program focused on customs procedures, public service, administration, communication, and organizational skills.",
        "skills" => [
            "Communication",
            "Public Service",
            "Organization",
            "Leadership"
        ],
        "color" => "customs"
    ],

    [
        "code" => "BTVTEd",
        "name" => "Bachelor of Technical-Vocational Teacher Education",
        "icon" => "fa-solid fa-chalkboard-user",
        "description" => "A program designed for students interested in teaching, training, communication, creativity, and technical-vocational education.",
        "skills" => [
            "Teaching",
            "Communication",
            "Creativity",
            "Leadership"
        ],
        "color" => "education"
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Degree Information | FuturePath</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet"
          href="degree_information.css?v=<?php echo time(); ?>">

</head>

<body>

<div class="container">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div class="logo-text">
                <h2>FuturePath</h2>
                <p>Plan Today. Succeed Tomorrow.</p>
            </div>

        </div>


        <ul class="menu">

            <li>
                <a href="students_dashboard.php">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="profile.php">
                    <i class="fa-regular fa-user"></i>
                    <span>Profile</span>
                </a>
            </li>

            <li>
                <a href="ai_assessment.php">
                    <i class="fa-solid fa-brain"></i>
                    <span>AI Assessment</span>
                </a>
            </li>

            <li>
                <a href="recommendation_results.php">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Recommendation Results</span>
                </a>
            </li>

            <li class="active">
                <a href="degree_information.php">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Degree Information</span>
                </a>
            </li>

            <li>
                <a href="degree_selection.php">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Degree Selection</span>
                </a>
            </li>

            <li>
                <a href="ai_academic_companion.php">
                    <i class="fa-solid fa-robot"></i>
                    <span>Curriculum-Aware AI Academic Companion</span>
                </a>
            </li>

            <li>
                <a href="settings.php">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

        </ul>


        <div class="logout">

            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- ================= MAIN CONTENT ================= -->
    <main class="main-content">

        <!-- HEADER -->
        <section class="header">

            <div>

                <h1>Explore Degree Programs</h1>

                <p>
                    Discover the available degree programs and find out which
                    program best matches your interests, skills, and goals.
                </p>

            </div>

            <a href="ai_assessment.php" class="assessment-btn">

                <i class="fa-solid fa-brain"></i>

                Take AI Assessment

            </a>

        </section>


        <!-- ================= INTRO ================= -->
        <section class="intro-card">

            <div class="intro-icon">
                <i class="fa-solid fa-compass"></i>
            </div>

            <div>

                <h2>Find the Right Path for You</h2>

                <p>
                    Explore each degree program to better understand the skills,
                    interests, and areas that may match your future academic path.
                </p>

            </div>

        </section>


        <!-- ================= DEGREE CARDS ================= -->
        <section class="degree-grid">

            <?php foreach ($degrees as $degree): ?>

                <div class="degree-card">

                    <div class="degree-card-top">

                        <div class="degree-icon <?php echo $degree["color"]; ?>">

                            <i class="<?php echo $degree["icon"]; ?>"></i>

                        </div>

                        <span class="degree-code">
                            <?php echo htmlspecialchars($degree["code"]); ?>
                        </span>

                    </div>


                    <h2>
                        <?php echo htmlspecialchars($degree["name"]); ?>
                    </h2>


                    <p class="degree-description">
                        <?php echo htmlspecialchars($degree["description"]); ?>
                    </p>


                    <h3>Key Areas & Skills</h3>


                    <div class="degree-tags">

                        <?php foreach ($degree["skills"] as $skill): ?>

                            <span class="tag">
                                <?php echo htmlspecialchars($skill); ?>
                            </span>

                        <?php endforeach; ?>

                    </div>


                    <div class="degree-actions">

                        <a href="degree_selection.php?degree=<?php echo urlencode($degree["code"]); ?>"
                           class="select-degree-btn">

                            <i class="fa-solid fa-check"></i>

                            Select Degree

                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </section>


        <!-- ================= CTA ================= -->
        <section class="cta-section">

            <div>

                <h2>Still Not Sure Which Degree to Choose?</h2>

                <p>
                    Take the AI Assessment and get personalized degree
                    recommendations based on your answers.
                </p>

            </div>

            <a href="ai_assessment.php" class="cta-btn">

                <i class="fa-solid fa-wand-magic-sparkles"></i>

                Get My Recommendation

            </a>

        </section>

    </main>

</div>

</body>
</html>