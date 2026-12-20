<?php
namespace Blog\Controllers;
use Blog\Core\Controller;

class SignUp extends Controller
{
    public function index()
    {
        $userModel = new \Blog\Models\UserModel();
        if (isset($_POST['signup'])) {
            if (!$this->verifyCsrf($_POST['csrf_token'] ?? null)) {
                $this->view('Auth/SignUp', ['error' => 'Your session expired. Please try again.']);
                return;
            }

            $name = strip_tags(trim($_POST['name'] ?? ''));
            $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
            $pass = $_POST['password'] ?? '';
            $dobDay   = (int) ($_POST['dob_day']   ?? 0);
            $dobMonth = (int) ($_POST['dob_month'] ?? 0);
            $dobYear  = (int) ($_POST['dob_year']  ?? 0);
            $dob = ($dobDay && $dobMonth && $dobYear)
                ? sprintf('%04d-%02d-%02d', $dobYear, $dobMonth, $dobDay)
                : '';
            if ($dob !== '' && !checkdate($dobMonth, $dobDay, $dobYear)) {
                $this->view('Auth/SignUp', ['error' => 'Please choose a valid date of birth']);
                return;
            }
            $gender = in_array($_POST['gender'] ?? '', ['male', 'female']) ? $_POST['gender'] : 'male';
            $profession = strip_tags(trim($_POST['profession'] ?? ''));
            $bio = strip_tags(trim($_POST['bio'] ?? ''));

            if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $pass) {
                if (strlen($pass) < $userModel::MIN_PASSWORD) {
                    $this->view('Auth/SignUp', ['error' => 'Password must be at least ' . $userModel::MIN_PASSWORD . ' characters']);
                    return;
                }
                if ($userModel->findByEmail($email)) {
                    $error = "Email already exists";
                    $this->view('Auth/SignUp', ['error' => $error]);
                    return;
                }
                if (!$userModel->createAccount($name, $email, $pass, 'user', $dob, $profession, $bio, $gender)) {
                    $this->view('Auth/SignUp', ['error' => 'That name or email is already taken']);
                    return;
                }
                header("Location: " . ROOT . "Login?msg=account_created");
                exit;
            } else {
                $error = "All fields are required";
                $this->view('Auth/SignUp', ['error' => $error]);
                return;
            }
        }
        $this->view('Auth/SignUp');
    }
}