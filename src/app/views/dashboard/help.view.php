<?php
$isAdmin = ($_SESSION['status'] ?? null) === 'admin';
$sections = [
    'Reading' => [
        'How do I find a post?' => 'Type in the search box on the <a href="news">News</a> page and press Enter. It looks through titles, excerpts, topics and author names. To see one topic only, click its name under the search box.',
        'How do I keep a post for later?' => 'Click the save icon on a post. You will find it under <a href="saved">Saved</a>. Click the icon again to remove it.',
        'Where are the posts I liked or commented on?' => 'They are listed under <a href="history">History</a>.',
        'How do I share a post?' => 'Open the post and click <strong>Share</strong> at the bottom. Your device offers its usual apps, or the link is copied for you to paste.',
    ],
    'Writing' => [
        'How do I publish a post?' => 'On the <a href="news">News</a> page, click <strong>Write Post</strong>. A title, a category and the content are required. The excerpt is the short text shown on the post\'s card.',
        'Which cover images can I use?' => 'JPG, PNG, GIF or WebP files up to 2 MB. Without one, the post gets the default image.',
        'Can I finish a post later?' => 'Yes. Click <strong>Save draft</strong> instead of publishing. Only you can see a draft. To continue or publish it, edit it from your <a href="profile">Profile</a>.',
        'Can I format my text?' => 'Yes. Posts use Markdown, for example <code>**bold**</code>, <code>*italic*</code> and <code># Heading</code>.',
        'How do I edit or delete my post?' => 'Open your <a href="profile">Profile</a>. Each of your posts there has edit and delete buttons. Deleting a post also deletes its comments and likes, and can\'t be undone.',
        'How do I edit or delete a comment?' => 'Open the post and use the buttons next to your comment.',
    ],
    'Your account' => [
        'How do I change my name, bio or picture?' => 'Use <strong>Edit Profile Info</strong> and <strong>Profile Picture</strong> in <a href="settings">Settings</a>.',
        'How do I change my password?' => 'In <a href="settings">Settings</a>, open <strong>Edit Profile Info</strong> and enter your current password and a new one of at least 8 characters.',
        'How do I change my email address?' => 'Use <strong>Email Address</strong> in <a href="settings">Settings</a>. You need your current password.',
        'How do I delete my account?' => 'Use <strong>Delete Account</strong> in <a href="settings">Settings</a>. Your posts, comments and likes are deleted too, and this can\'t be undone.',
        'I forgot my password. What now?' => 'On the sign-in page, click <strong>Forgot password?</strong> and enter your email address. The link we send works for one hour.',
        'What does "Remember me" do?' => 'It keeps you signed in on that device for 30 days. Logging out ends it, and so does changing your password on another device. Don\'t use it on a shared computer.',
        'How do I switch between light and dark?' => 'Click the sun or moon icon in the menu.',
    ],
];
if ($isAdmin) {
    $sections['For admins'] = [
        'How do I manage categories?' => 'Open <strong>Categories</strong> in <a href="settings">Settings</a> to add, rename or delete them. If a category has posts, choose where to move them before deleting it.',
        'How do I ban or delete someone?' => 'Open <a href="users">Users</a>. A banned person is signed out and can\'t sign in, but their posts stay. Deleting an account also deletes everything in it. To act on an admin, remove their admin role first.',
        'How do I add another admin?' => 'Click <strong>Make admin</strong> next to someone in <a href="users">Users</a>, or use <strong>Create Admin Account</strong> in <a href="settings">Settings</a>.',
        'Can I remove someone else\'s post or comment?' => 'Yes. Admins see a delete button on every post in <a href="news">News</a> and on every comment.',
        'What do the Overview figures mean?' => 'They are counted live from the blog. The chart covers today and the six days before it.',
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Help — The.Blog</title>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ROOT ?>src/public/assets/css/dashboard.css">

</head>
<body>
    <div class="container-fluid p-0">
    <div class="row g-0">

        <?php include_once FILELOAD . '/components/dash_nav.php'; ?>

        <div class="main-content col p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                <h5 class="fw-bold mb-0">Help Center</h5>
            </div>
            <?php $n = 0; ?>
            <?php foreach ($sections as $heading => $questions): ?>
                <h6 class="fw-bold mb-2"><?= $heading ?></h6>
                <div class="accordion shadow-sm mb-4">
                    <?php foreach ($questions as $question => $answer): ?>
                        <?php $n++; ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed py-3" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#help<?= $n ?>" aria-expanded="false" aria-controls="help<?= $n ?>">
                                    <?= htmlspecialchars($question) ?>
                                </button>
                            </h2>
                            <div id="help<?= $n ?>" class="accordion-collapse collapse">
                                <div class="accordion-body small"><?= $answer ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
