<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | FuturePath</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="profile.css">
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
                    Dashboard
                </a>
            </li>

            <li class="active">
                <a href="profile.php">
                    <i class="fa-regular fa-user"></i>
                    Profile
                </a>
            </li>

            <li>
                <a href="ai_assessment.php">
                    <i class="fa-solid fa-brain"></i>
                    AI Assessment
                </a>
            </li>

            <li>
                <a href="recommendation_results.php">
                    <i class="fa-solid fa-chart-column"></i>
                    Recommendation Results
                </a>
            </li>

            <li>
                <a href="degree_information.php">
                    <i class="fa-solid fa-book-open"></i>
                    Degree Information
                </a>
            </li>

            <li>
                <a href="degree_selection.php">
                    <i class="fa-solid fa-list-check"></i>
                    Degree Selection
                </a>
            </li>

            <li>
                <a href="ai_academic_companion.php">
                    <i class="fa-solid fa-robot"></i>
                    Curriculum-Aware AI Academic Companion
                </a>
            </li>

            <li>
                <a href="settings.php">
                    <i class="fa-solid fa-gear"></i>
                    Settings
                </a>
            </li>

        </ul>

        <div class="logout">

            <a href="logout.php"> 

                <i class="fa-solid fa-right-from-bracket"></i>

                Logout

            </a>

        </div>

    </aside>

    <!-- =======================
         MAIN CONTENT
    ======================== -->

    <main class="main-content">

        <div class="page-header">

            <h1>My Profile</h1>

            <p>Manage your personal and academic information.</p>

        </div>

        <form action="update_profile.php" method="POST" enctype="multipart/form-data">

            <!-- =======================
                 PERSONAL INFORMATION
            ======================== -->

            <div class="profile-card">

                <div class="profile-image">

                    <img
                    src="<?php echo !empty($user['profile_picture']) ? $user['profile_picture'] : 'images/default-profile.png'; ?>"
                    id="preview"
                    alt="Profile Picture">

                    <input type="file" name="profile_picture">

                </div>

                <div class="profile-info">

                    <div class="input-group">

                        <label>Full Name</label>

                        <input
                        
                          type="text"
                          name="fullname"
                          pattern="[A-Za-z ]+"
                          title="Letters and spaces only"
                          required>
                        

                    </div>

                    <div class="input-group">

                        <label>Email Address</label>

                        <input
                         type="email"
                         name="email"
                         required>
                       
                    </div>

                    <div class="input-group">

                        <label>Contact Number</label>

                        <input
                        type="text"
                        name="contact_number"
                        pattern="09[0-9]{9}"
                        maxlength="11"
                        placeholder="09XXXXXXXXX"
                        required>
                        

                    </div>

                    <div class="input-group">

                        <label>Gender</label>

                        <select name="gender">

                            <option value="">Select Gender</option>

                            <option value="Male" <?php if(($user['gender'] ?? '')=="Male") echo "selected"; ?>>Male</option>

                            <option value="Female" <?php if(($user['gender'] ?? '')=="Female") echo "selected"; ?>>Female</option>

                        </select>

                    </div>

                    <div class="input-group">

                        <label>Birth Date</label>

                        <input
                        type="date"
                        name="birthdate"
                        value="<?php echo $user['birthdate'] ?? ''; ?>">

                    </div>

                    <div class="input-group">

                        <label>Address</label>

                        <textarea
                        name="address"
                        rows="3"
                        placeholder="Enter your complete address"><?php echo $user['address'] ?? ''; ?></textarea>

                    </div>

                </div>

            </div>

                    <!-- =========================
             Academic Information
        ========================== -->

        <div class="profile-card">

            <h2>

                <i class="fa-solid fa-school"></i>

                Academic Information

            </h2>

            <div class="grid-2">

                <div class="input-group">

                    <label>Current School</label>

                    <input
                    type="text"
                    name="school"
                    value="<?php echo $user['school'] ?? ''; ?>"
                    placeholder="Bulacan Polytechnic College">

                </div>

                <div class="input-group">

                    <label>Senior High Strand</label>

                    <select name="strand">

                        <option value="">Select Strand</option>

                        <option value="STEM"
                        <?php if(($user['strand'] ?? '')=="STEM") echo "selected"; ?>>
                        STEM
                        </option>

                        <option value="ABM"
                        <?php if(($user['strand'] ?? '')=="ABM") echo "selected"; ?>>
                        ABM
                        </option>

                        <option value="HUMSS"
                        <?php if(($user['strand'] ?? '')=="HUMSS") echo "selected"; ?>>
                        HUMSS
                        </option>

                        <option value="ICT"
                        <?php if(($user['strand'] ?? '')=="ICT") echo "selected"; ?>>
                        ICT
                        </option>

                        <option value="TVL"
                        <?php if(($user['strand'] ?? '')=="TVL") echo "selected"; ?>>
                        TVL
                        </option>

                        <option value="GAS"
                        <?php if(($user['strand'] ?? '')=="GAS") echo "selected"; ?>>
                        GAS
                        </option>

                    </select>

                </div>

                <div class="input-group">

                    <label>Graduation Year</label>

                    <input
                       type="number"
                       name="graduation_year"
                       min="2020"
                       max="2100"
                       required
                       placeholder="2026">
                    
                    

                </div>

                <div class="input-group">

                    <label>Dream Career</label>

                    <input
                    type="text"
                    name="dream_career"
                    value="<?php echo $user['dream_career'] ?? ''; ?>"
                    placeholder="Software Engineer">

                </div>

            </div>

        </div>

                <!-- =========================
             Learning Preferences
        ========================== -->

        <div class="profile-card">

            <h2>

                <i class="fa-solid fa-brain"></i>

                Learning Preferences

            </h2>

            <div class="grid-2">

                <div class="input-group">

                    <label>Favorite Subject</label>

                    <input
                    type="text"
                    name="favorite_subject"
                    value="<?php echo $user['favorite_subject'] ?? ''; ?>"
                    placeholder="e.g. Mathematics">

                </div>

                <div class="input-group">

                    <label>Learning Style</label>

                    <select name="learning_style">

                        <option value="">Select Learning Style</option>

                        <option value="Visual"
                        <?php if(($user['learning_style'] ?? '')=="Visual") echo "selected"; ?>>
                        Visual
                        </option>

                        <option value="Auditory"
                        <?php if(($user['learning_style'] ?? '')=="Auditory") echo "selected"; ?>>
                        Auditory
                        </option>

                        <option value="Reading/Writing"
                        <?php if(($user['learning_style'] ?? '')=="Reading/Writing") echo "selected"; ?>>
                        Reading / Writing
                        </option>

                        <option value="Kinesthetic"
                        <?php if(($user['learning_style'] ?? '')=="Kinesthetic") echo "selected"; ?>>
                        Kinesthetic
                        </option>

                    </select>

                </div>

            </div>

        </div>

        <!-- =========================
             SAVE BUTTON
        ========================== -->

        <div class="save-btn">

            <button type="submit">

                <i class="fa-solid fa-floppy-disk"></i>

                Save Changes

            </button>

        </div>

    </form>

    </main>

</div>

<!-- =========================
     IMAGE PREVIEW
========================= -->

<script>

const fileInput = document.querySelector("input[name='profile_picture']");
const preview = document.getElementById("preview");

fileInput.addEventListener("change", function(){

    if(this.files && this.files[0]){

        const reader = new FileReader();

        reader.onload = function(e){

            preview.src = e.target.result;

        }

        reader.readAsDataURL(fileInput.files[0]);

    }

});

</script>

</body>
</html>