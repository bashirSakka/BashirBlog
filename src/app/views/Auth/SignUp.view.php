<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beautiful Form Page</title>
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/sign.css">
    <link rel="stylesheet" href="<?= ROOT ?>/node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body>
    <?php
    include_once "../../Controller/AuthControl.php";
    if (isset($_POST['signup'])) {
        $name = $_POST['fullname'];
        $email = $_POST['email'];
        $pass = $_POST['password'];

        $dob = $_POST['dob'];
        $bio = $_POST['bio'];
        $prof = $_POST['profession'];


        createAccount($name, $email, $pass, '', $dob, $bio, $prof);
        header('location:' . $_SERVER["REQUEST_URI"]);
    }

    ?>
    <div class="form-container">
        <h2>Registration Form</h2>
        <form action="#" method="post">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="example@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob">
            </div>

            <div class="form-group">
                <label class="mb-2">Profession</label>

                <div class="btn-group d-flex align-items-center  justify-content-between flex-wrap g-2" role="group">

                    <input type="radio" class="btn-check " value="sharia" id="option1" name="profession"
                        autocomplete="off">
                    <label class="btn btn-outline-primary m-1 round-0" for="option1">Diplom In Sharia</label><br>

                    <input type="radio" class="btn-check" value="technology" id="option2" name="profession"
                        autocomplete="off">
                    <label class="btn btn-outline-primary m-1" for="option2">Diplom In Technology</label><br>

                    <input type="radio" class="btn-check" value="arabic" id="option3" name="profession"
                        autocomplete="off">
                    <label class="btn btn-outline-primary m-1" for="option3">Diplom In Arabic
                        Language</label><br>

                    <input type="radio" class="btn-check" value="science" id="option4" name="profession"
                        autocomplete="off">
                    <label class="btn btn-outline-primary m-1" for="option4">Diplom In Science</label><br>

                    <input type="radio" class="btn-check" value="designer" id="option5" name="profession"
                        autocomplete="off">
                    <label class="btn btn-outline-primary m-1" for="option5">Diplom In Designer</label><br>


                </div>
            </div>



            <div class="form-group">
                <label for="bio">Short Bio</label>
                <textarea id="bio" name="bio" rows="4" placeholder="Write a few lines about yourself..."></textarea>
            </div>

            <button type="submit" name="signup">Submit Form</button>
        </form>
        <br>
        <br>


        <a href="Login.php">
            <button>if you have an account click here</button>
        </a>
    </div>

</body>

</html>