<?php
session_start();

/* ===========================
   GET SELECTED DEGREE
=========================== */

$selectedDegree = $_SESSION["selected_degree"] ?? "No degree selected yet";


/* ===========================
   SAMPLE USER DATA
   Later, pwede itong kunin
   mula sa database.
=========================== */

$userName = $_SESSION["user_name"] ?? "Student";


/* ===========================
   DEGREE-SPECIFIC CONTENT
=========================== */

$degreeData = [

    "Bachelor of Science in Information Systems (BSIS)" => [
        "short" => "BSIS",
        "message" => "I can help you understand your Information Systems subjects, programming concepts, systems analysis, databases, and other topics related to your curriculum.",
        "subjects" => [
            "Programming Fundamentals",
            "Database Management",
            "Systems Analysis and Design",
            "Web Development"
        ]
    ],

    "Bachelor of Science in Office Management (BSOM)" => [
        "short" => "BSOM",
        "message" => "I can help you understand office administration, business communication, management, and other topics related to your curriculum.",
        "subjects" => [
            "Office Administration",
            "Business Communication",
            "Records Management",
            "Business Management"
        ]
    ],

    "Bachelor of Science in Accounting Information System (BSAIS)" => [
        "short" => "BSAIS",
        "message" => "I can help you understand accounting, finance, information systems, and other topics related to your curriculum.",
        "subjects" => [
            "Financial Accounting",
            "Management Accounting",
            "Accounting Information Systems",
            "Business Finance"
        ]
    ],

    "Bachelor of Science in Customs Administration (BSCA)" => [
        "short" => "BSCA",
        "message" => "I can help you understand customs laws, trade, logistics, and other topics related to your curriculum.",
        "subjects" => [
            "Customs Laws",
            "Tariff and Customs Code",
            "International Trade",
            "Logistics Management"
        ]
    ],

    "Bachelor of Technical-Vocational Teacher Education (BTVTEd)" => [
        "short" => "BTVTEd",
        "message" => "I can help you understand teaching strategies, technical-vocational education, and other topics related to your curriculum.",
        "subjects" => [
            "Teaching Strategies",
            "Curriculum Development",
            "Assessment of Learning",
            "Technical-Vocational Education"
        ]
    ]

];


/* ===========================
   DEFAULT DATA
=========================== */

$currentDegree = $degreeData[$selectedDegree] ?? [

    "short" => "BPC",

    "message" =>
        "Select your degree program first so I can provide more personalized academic assistance.",

    "subjects" => [
        "Academic Planning",
        "Study Skills",
        "Course Selection",
        "Career Preparation"
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        AI Academic Companion | FuturePath
    </title>


    <!-- GOOGLE FONT -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    >


    <!-- CSS -->

    <link
        rel="stylesheet"
        href="ai_academic_companion.css?v=<?php echo time(); ?>"
    >

</head>


<body>


<div class="container">


    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">


        <!-- LOGO -->

        <div class="logo">

            <div class="logo-icon">

                <i class="fa-solid fa-graduation-cap"></i>

            </div>


            <div class="logo-text">

                <h2>FuturePath</h2>

                <p>
                    Plan Today. Succeed Tomorrow.
                </p>

            </div>

        </div>


        <!-- MENU -->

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


            <li>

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


            <li class="active">

                <a href="ai_academic_companion.php">

                    <i class="fa-solid fa-robot"></i>

                    <span>
                        Curriculum-Aware AI Academic Companion
                    </span>

                </a>

            </li>


            <li>

                <a href="settings.php">

                    <i class="fa-solid fa-gear"></i>

                    <span>Settings</span>

                </a>

            </li>


        </ul>


        <!-- LOGOUT -->

        <div class="logout">

            <a href="logout.php">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Logout</span>

            </a>

        </div>


    </aside>


    <!-- ================= MAIN CONTENT ================= -->

    <main class="main-content">


        <!-- ================= HEADER ================= -->

        <section class="header">


            <div class="header-content">


                <span class="step-label">

                    YOUR AI LEARNING COMPANION

                </span>


                <h1>

                    Hello, <?php echo htmlspecialchars($userName); ?>!

                </h1>


                <p>

                    Get personalized academic support based on your
                    selected BPC degree program.

                </p>


            </div>


            <div class="header-icon">

                <i class="fa-solid fa-robot"></i>

            </div>


        </section>


        <!-- ================= CURRENT DEGREE ================= -->

        <section class="degree-context">


            <div class="context-icon">

                <i class="fa-solid fa-graduation-cap"></i>

            </div>


            <div class="context-content">


                <span>
                    YOUR SELECTED DEGREE
                </span>


                <h2>

                    <?php echo htmlspecialchars($selectedDegree); ?>

                </h2>


                <p>

                    Your AI Academic Companion will provide guidance
                    based on this program and its related subjects.

                </p>


            </div>


            <div class="degree-badge">

                <?php echo htmlspecialchars($currentDegree["short"]); ?>

            </div>


        </section>


        <!-- ================= MAIN AI AREA ================= -->

        <section class="academic-grid">


            <!-- ================= CHAT AREA ================= -->

            <div class="chat-card">


                <!-- CHAT HEADER -->

                <div class="chat-header">


                    <div class="ai-profile">


                        <div class="ai-avatar">

                            <i class="fa-solid fa-robot"></i>

                        </div>


                        <div>

                            <h2>
                                FuturePath AI
                            </h2>


                            <span>

                                <i class="fa-solid fa-circle"></i>

                                Ready to help

                            </span>

                        </div>


                    </div>


                    <button
                        type="button"
                        class="clear-chat-btn"
                    >

                        <i class="fa-solid fa-trash"></i>

                    </button>


                </div>


                <!-- CHAT BODY -->

                <div class="chat-body">


                    <!-- AI MESSAGE -->

                    <div class="message ai-message">


                        <div class="message-avatar">

                            <i class="fa-solid fa-robot"></i>

                        </div>


                        <div class="message-content">


                            <p>

                                Hi <?php echo htmlspecialchars($userName); ?>!
                                👋

                            </p>


                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $currentDegree["message"]
                                );
                                ?>

                            </p>


                            <p>

                                What would you like to learn today?

                            </p>


                        </div>


                    </div>


                </div>


                <!-- CHAT INPUT -->

                <div class="chat-input-area">


                    <input
                        type="text"
                        id="userMessage"
                        placeholder="Ask something about your studies..."
                    >


                    <button
                        type="button"
                        id="sendMessage"
                    >

                        <i class="fa-solid fa-paper-plane"></i>

                    </button>


                </div>


            </div>


            <!-- ================= RIGHT PANEL ================= -->

            <div class="companion-sidebar">


                <!-- QUICK QUESTIONS -->

                <div class="quick-card">


                    <div class="card-title">

                        <i class="fa-solid fa-bolt"></i>

                        <h3>
                            Suggested Questions
                        </h3>

                    </div>


                    <button
                        class="suggestion-btn"
                        type="button"
                    >

                        Explain my current subject in simple terms.

                    </button>


                    <button
                        class="suggestion-btn"
                        type="button"
                    >

                        Help me create a study plan.

                    </button>


                    <button
                        class="suggestion-btn"
                        type="button"
                    >

                        Give me a practice quiz.

                    </button>


                    <button
                        class="suggestion-btn"
                        type="button"
                    >

                        Help me understand a difficult lesson.

                    </button>


                </div>


                <!-- RELATED SUBJECTS -->

                <div class="quick-card">


                    <div class="card-title">

                        <i class="fa-solid fa-book"></i>

                        <h3>
                            Related Subjects
                        </h3>

                    </div>


                    <div class="subject-list">


                        <?php foreach (
                            $currentDegree["subjects"]
                            as
                            $subject
                        ): ?>


                            <div class="subject-item">

                                <i class="fa-solid fa-book-open"></i>

                                <span>

                                    <?php
                                    echo htmlspecialchars($subject);
                                    ?>

                                </span>

                            </div>


                        <?php endforeach; ?>


                    </div>


                </div>


                <!-- AI NOTICE -->

                <div class="ai-notice">


                    <i class="fa-solid fa-circle-info"></i>


                    <p>

                        AI responses are designed to support your learning
                        and should be used together with your official
                        course materials and instructor guidance.

                    </p>


                </div>


            </div>


        </section>


    </main>


</div>


<!-- ================= JAVASCRIPT ================= -->

<script>

const sendButton =
document.getElementById("sendMessage");

const userMessage =
document.getElementById("userMessage");

const chatBody =
document.querySelector(".chat-body");


function sendUserMessage() {

    const message =
    userMessage.value.trim();


    if (message === "") {

        return;

    }


    const userMessageHTML = `

        <div class="message user-message">

            <div class="message-content">

                <p>
                    ${message}
                </p>

            </div>

        </div>

    `;


    chatBody.insertAdjacentHTML(
        "beforeend",
        userMessageHTML
    );


    userMessage.value = "";


    chatBody.scrollTop =
    chatBody.scrollHeight;


    setTimeout(() => {

        const aiResponse = `

            <div class="message ai-message">

                <div class="message-avatar">

                    <i class="fa-solid fa-robot"></i>

                </div>

                <div class="message-content">

                    <p>

                        This is a sample AI response.
                        Later, we can connect this section
                        to an actual AI API so FuturePath can
                        provide personalized academic assistance.

                    </p>

                </div>

            </div>

        `;


        chatBody.insertAdjacentHTML(
            "beforeend",
            aiResponse
        );


        chatBody.scrollTop =
        chatBody.scrollHeight;


    }, 600);

}


sendButton.addEventListener(
    "click",
    sendUserMessage
);


userMessage.addEventListener(
    "keypress",
    function(event) {

        if (event.key === "Enter") {

            sendUserMessage();

        }

    }
);


document.querySelectorAll(
    ".suggestion-btn"
)
.forEach(function(button) {

    button.addEventListener(
        "click",
        function() {

            userMessage.value =
            this.textContent.trim();

            sendUserMessage();

        }
    );

});

</script>


</body>

</html>