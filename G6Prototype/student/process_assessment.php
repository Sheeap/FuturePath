<?php
session_start();

/* =========================
   CHECK FORM SUBMISSION
========================= */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ai_assessment.php");
    exit();
}


/* =========================
   GET STUDENT ANSWERS
========================= */

$subjects = $_POST["subjects"] ?? [];
$skills = $_POST["skills"] ?? [];
$interests = $_POST["interests"] ?? [];


/* =========================
   BPC DEGREE SCORES
========================= */

$scores = [

    "BS Information Systems" => 0,
    "BS Office Management" => 0,
    "BS Accounting Information System" => 0,
    "BS Customs Administration" => 0,
    "BTVTEd" => 0

];


/* =========================
   SCORE BREAKDOWN
========================= */

$breakdown = [

    "BS Information Systems" => [
        "Analytical Thinking" => 0,
        "Technology Interest" => 0,
        "Problem Solving" => 0,
        "Learning Style Match" => 0
    ],

    "BS Office Management" => [
        "Communication" => 0,
        "Organization" => 0,
        "Leadership" => 0,
        "Business Interest" => 0
    ],

    "BS Accounting Information System" => [
        "Mathematics" => 0,
        "Analytical Thinking" => 0,
        "Accounting Interest" => 0,
        "Problem Solving" => 0
    ],

    "BS Customs Administration" => [
        "Public Service Interest" => 0,
        "Communication" => 0,
        "Organization" => 0,
        "Leadership" => 0
    ],

    "BTVTEd" => [
        "Teaching Interest" => 0,
        "Communication" => 0,
        "Creativity" => 0,
        "Leadership" => 0
    ]

];


/* =========================
   SUBJECT SCORING
========================= */

foreach ($subjects as $subject) {

    switch ($subject) {

        case "Programming":

            $scores["BS Information Systems"] += 25;

            $breakdown["BS Information Systems"]["Technology Interest"] += 25;

            break;


        case "Mathematics":

            $scores["BS Information Systems"] += 10;
            $scores["BS Accounting Information System"] += 25;

            $breakdown["BS Information Systems"]["Analytical Thinking"] += 10;

            $breakdown["BS Accounting Information System"]["Mathematics"] += 25;

            break;


        case "Business":

            $scores["BS Office Management"] += 25;
            $scores["BS Accounting Information System"] += 10;

            $breakdown["BS Office Management"]["Business Interest"] += 25;

            $breakdown["BS Accounting Information System"]["Analytical Thinking"] += 10;

            break;


        case "Accounting":

            $scores["BS Accounting Information System"] += 30;

            $breakdown["BS Accounting Information System"]["Accounting Interest"] += 30;

            break;


        case "Communication":

            $scores["BS Office Management"] += 15;
            $scores["BS Customs Administration"] += 15;
            $scores["BTVTEd"] += 15;

            $breakdown["BS Office Management"]["Communication"] += 15;

            $breakdown["BS Customs Administration"]["Communication"] += 15;

            $breakdown["BTVTEd"]["Communication"] += 15;

            break;


        case "Teaching":

            $scores["BTVTEd"] += 30;

            $breakdown["BTVTEd"]["Teaching Interest"] += 30;

            break;

    }

}


/* =========================
   SKILLS SCORING
========================= */

foreach ($skills as $skill) {

    switch ($skill) {

        case "Programming":

            $scores["BS Information Systems"] += 25;

            $breakdown["BS Information Systems"]["Technology Interest"] += 25;

            break;


        case "Problem Solving":

            $scores["BS Information Systems"] += 20;
            $scores["BS Accounting Information System"] += 15;

            $breakdown["BS Information Systems"]["Problem Solving"] += 20;

            $breakdown["BS Accounting Information System"]["Problem Solving"] += 15;

            break;


        case "Leadership":

            $scores["BS Office Management"] += 15;
            $scores["BS Customs Administration"] += 15;
            $scores["BTVTEd"] += 15;

            $breakdown["BS Office Management"]["Leadership"] += 15;

            $breakdown["BS Customs Administration"]["Leadership"] += 15;

            $breakdown["BTVTEd"]["Leadership"] += 15;

            break;


        case "Communication":

            $scores["BS Office Management"] += 20;
            $scores["BS Customs Administration"] += 20;
            $scores["BTVTEd"] += 20;

            $breakdown["BS Office Management"]["Communication"] += 20;

            $breakdown["BS Customs Administration"]["Communication"] += 20;

            $breakdown["BTVTEd"]["Communication"] += 20;

            break;


        case "Organization":

            $scores["BS Office Management"] += 25;
            $scores["BS Customs Administration"] += 10;

            $breakdown["BS Office Management"]["Organization"] += 25;

            $breakdown["BS Customs Administration"]["Organization"] += 10;

            break;


        case "Creativity":

            $scores["BTVTEd"] += 20;

            $breakdown["BTVTEd"]["Creativity"] += 20;

            break;

    }

}


/* =========================
   INTEREST SCORING
========================= */

foreach ($interests as $interest) {

    switch ($interest) {

        case "Technology":

            $scores["BS Information Systems"] += 30;

            $breakdown["BS Information Systems"]["Technology Interest"] += 30;

            break;


        case "Business":

            $scores["BS Office Management"] += 20;

            $breakdown["BS Office Management"]["Business Interest"] += 20;

            break;


        case "Finance":

            $scores["BS Accounting Information System"] += 30;

            $breakdown["BS Accounting Information System"]["Accounting Interest"] += 30;

            break;


        case "Teaching":

            $scores["BTVTEd"] += 30;

            $breakdown["BTVTEd"]["Teaching Interest"] += 30;

            break;


        case "Public Service":

            $scores["BS Customs Administration"] += 30;

            $breakdown["BS Customs Administration"]["Public Service Interest"] += 30;

            break;

    }

}


/* =========================
   SORT RESULTS
========================= */

arsort($scores);


/* =========================
   TOP RECOMMENDATION
========================= */

$topDegree = array_key_first($scores);

$topScore = $scores[$topDegree];


/* =========================
   SAVE RESULT TEMPORARILY
========================= */

$_SESSION["assessment_result"] = [

    "recommended_degree" => $topDegree,

    "match_score" => min($topScore, 100),

    "all_scores" => $scores,

    "score_breakdown" => $breakdown[$topDegree],

    "subjects" => $subjects,

    "skills" => $skills,

    "interests" => $interests

];


/* =========================
   REDIRECT TO RESULTS
========================= */

header("Location: recommendation_results.php");

exit();

?>