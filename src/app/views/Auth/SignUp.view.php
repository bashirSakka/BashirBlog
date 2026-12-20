<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account — The.Blog</title>
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/sign.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<div class="form-container">
    <h2>Join The.Blog</h2>
    <form action="#" method="post">
        <?= \Blog\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="name" placeholder="Enter your name" maxlength="50" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="example@email.com" maxlength="50" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters" minlength="8" autocomplete="new-password" required>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <div class="d-flex gap-2">
                <select name="dob_day" class="form-select form-select-sm" style="width:80px;flex-shrink:0;">
                    <option value="">Day</option>
                    <?php for ($d = 1; $d <= 31; $d++): ?>
                        <option value="<?= $d ?>"><?= $d ?></option>
                    <?php endfor; ?>
                </select>
                <select name="dob_month" class="form-select form-select-sm" style="flex:1;">
                    <option value="">Month</option>
                    <?php foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $i => $m): ?>
                        <option value="<?= $i + 1 ?>"><?= $m ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="dob_year" class="form-select form-select-sm" style="width:90px;flex-shrink:0;">
                    <option value="">Year</option>
                    <?php for ($y = date('Y') - 10; $y >= date('Y') - 100; $y--): ?>
                        <option value="<?= $y ?>"><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="mb-2">Gender</label>
            <div class="btn-group d-flex gap-2" role="group">
                <input type="radio" class="btn-check" value="male" id="gender_male" name="gender" autocomplete="off" checked>
                <label class="btn btn-outline-primary" for="gender_male">Male</label>

                <input type="radio" class="btn-check" value="female" id="gender_female" name="gender" autocomplete="off">
                <label class="btn btn-outline-primary" for="gender_female">Female</label>
            </div>
        </div>

        <div class="form-group">
            <label class="mb-2">Profession</label>

            <div class="btn-group d-flex align-items-center  justify-content-between flex-wrap g-2" role="group">

                <input type="radio" class="btn-check " value="sharia" id="option1" name="profession" autocomplete="off">
                <label class="btn btn-outline-primary m-1 round-0" for="option1">Diplom In Sharia</label><br>

                <input type="radio" class="btn-check" value="technology" id="option2" name="profession"
                    autocomplete="off">
                <label class="btn btn-outline-primary m-1" for="option2">Diplom In Technology</label><br>

                <input type="radio" class="btn-check" value="arabic" id="option3" name="profession" autocomplete="off">
                <label class="btn btn-outline-primary m-1" for="option3">Diplom In Arabic
                    Language</label><br>

                <input type="radio" class="btn-check" value="science" id="option4" name="profession" autocomplete="off">
                <label class="btn btn-outline-primary m-1" for="option4">Diplom In Science</label><br>

                <input type="radio" class="btn-check" value="designer" id="option5" name="profession"
                    autocomplete="off">
                <label class="btn btn-outline-primary m-1" for="option5">Diplom In Designer</label><br>


            </div>
        </div>



        <div class="form-group">
            <label for="bio">Short Bio</label>
            <textarea id="bio" name="bio" rows="4" maxlength="225" placeholder="Write a few lines about yourself..."></textarea>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 mb-2" role="alert" style="font-size:.85rem;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <button type="submit" name="signup">Create account</button>
    </form>
    <br>
    <br>


    <a href="Login">
        <button>if you have an account click here</button>
    </a>
</div>

</body>

</html>