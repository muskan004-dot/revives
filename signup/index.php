<?php
session_start();

include '../config.php';
$query = new Database();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/");
        exit;
    } else if ($_SESSION['role'] == 'seller') {
        header("Location: ../seller/");
        exit;
    } else {
        header("Location: ../");
        exit;
    }
}

$msg = [];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $number = $_POST['number'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $existingUser = $query->executeQuery("SELECT * FROM accounts WHERE username='$username' OR email='$email' OR number='$number'");

    if ($existingUser->num_rows > 0) {
        $msg = [
            "title" => "Error!",
            "text" => "Username, email, or phone number already exists.",
            "icon" => "error"
        ];
    } else {
        $result = $query->registerUser($name, $number, $email, $username, $password, $role);
        $userDataRes = $query->executeQuery("SELECT * FROM accounts WHERE username='$username'");
        $userData = $userDataRes->fetch_assoc();

        if ($result && !empty($userData)) {
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $userData['id'];
            $_SESSION['name'] = $name;
            $_SESSION['number'] = $number;
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            setcookie('username', $username, time() + (86400 * 30), "/", "", true, true);
            setcookie('session_token',  session_id(), time() + (86400 * 30), "/", "", true, true);

            if ($role == 'admin') {
                header("Location: ../admin/");
                exit;
            } else if ($role == 'seller') {
                header("Location: ../seller/");
                exit;
            } else {
                header("Location: ../");
                exit;
            }
        } else {
            $msg = [
                "title" => "Error!",
                "text" => "An error occurred while saving the data.",
                "icon" => "error"
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../favicon.ico">
    <title>Join Revive | Sustainable Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../src/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="form-container" style="max-width: 600px;">
        <div class="brand-title">REVIVE</div>
        <div class="sub-title">Premium Marketplace</div>
        
        <h1>Create Account</h1>
        <p class="text-muted mb-4">Join our community of sustainable traders.</p>

        <form method="post" action="" id="signup-form">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="John Doe" required maxlength="30">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="number" placeholder="+1..." required maxlength="20">
                        <p class="error-message" id="number-error"></p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="john@example.com" required maxlength="255">
                        <p class="error-message" id="email-error"></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Account Role</label>
                        <select name="role" class="form-control" required style="width: 100%; padding: 18px 20px; border: 1px solid #eee; background: #f8f9fa; border-radius: 15px; height: 60px;">
                            <option value="user">Individual Buyer</option>
                            <option value="seller">Verified Seller</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="johndoe_99" required maxlength="255">
                <p class="error-message" id="username-error"></p>
            </div>

            <div class="form-group">
                <label>Secure Password</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" required maxlength="255">
                    <button type="button" id="toggle-password" class="password-toggle"><i class="fas fa-eye"></i></button>
                </div>
            </div>

            <button type="submit" name="submit" id="submit">CREATE ACCOUNT</button>

            <div class="text-center mt-4">
                <p>Already a member? <a href="../login/">Sign In</a></p>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($msg)): ?>
                Swal.fire({
                    title: "<?php echo $msg['title']; ?>",
                    text: "<?php echo $msg['text']; ?>",
                    icon: "<?php echo $msg['icon']; ?>",
                    confirmButtonColor: '#00b894'
                });
            <?php endif; ?>

            document.getElementById('toggle-password').addEventListener('click', function() {
                const passwordField = document.getElementById('password');
                const toggleIcon = this.querySelector('i');
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });
    </script>
</body>
</html>