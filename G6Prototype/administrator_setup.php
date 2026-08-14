<?php

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Create Administrator</title>

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link
rel="stylesheet" href="assets/css/administrator.css">

</head>

<body>

<div class="container">

<div class="left">

<img src="assets/images/bpclogo.png"
class="logo">

<h1>FuturePath</h1>

<h2>Create Administrator</h2>

<p>

This page should only be used once to create the first administrator account.

</p>

</div>

<div class="right">

<div class="card">

<h2>Administrator Setup</h2>



<form method="POST">

                    <div class="input-group">

                    <label>Full Name</label>

                    <input
                    type="text"
                    name="fullname"
                    placeholder="Enter administrator name"
                    required>

                </div>



                <div class="input-group">

                    <label>Email Address</label>

                    <input
                    type="email"
                    name="email"
                    placeholder="Enter administrator email"
                    required>

                </div>



                <div class="input-group">

                    <label>Password</label>

                    <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required>

                </div>



                <div class="input-group">

                    <label>Confirm Password</label>

                    <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm password"
                    required>

                </div>



                <button
                type="submit"
                name="create_admin"
                class="btn">

                    Create Administrator

                </button>

            </form>

        </div>

    </div>

</div>

</body>

</html>