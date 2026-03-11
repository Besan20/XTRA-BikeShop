<?php
include 'db.php';
include 'includes/header.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password_raw = $_POST['password'];
    $password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);
    $role = 'customer';

    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Username already exists!";
    } else {
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password_hashed', '$role')";
        if (mysqli_query($conn, $sql)) {
            
            $user_id = mysqli_insert_id($conn);
            
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            print "<script>alert('Account created! Welcome to XTRA.'); window.location.href='index.php';</script>";
        } else {
            $message = "Registration failed. Please try again.";
        }
    }
}
?>

<main class="bg-black min-h-screen flex items-center justify-center px-4">
    <div class="bg-[#111] p-8 rounded-[2rem] border border-white/5 w-full max-w-md">
        <h2 class="text-3xl font-bold text-white mb-6 text-center">Create Account</h2>
        
        <?php if($message): ?>
            <p class="text-red-500 mb-4 text-center font-medium"><?php print $message; ?></p>
        <?php endif; ?>
        
        <form method="POST" class="space-y-5">
            <div>
                <label class="text-gray-400 text-sm block mb-2">Username</label>
                <input type="text" name="username" required 
                       class="w-full bg-[#1a1a1a] border border-white/10 rounded-xl px-4 py-3 text-white focus:border-[#FF6B00] outline-none transition-all">
            </div>
            <div>
                <label class="text-gray-400 text-sm block mb-2">Password</label>
                <input type="password" name="password" required 
                       class="w-full bg-[#1a1a1a] border border-white/10 rounded-xl px-4 py-3 text-white focus:border-[#FF6B00] outline-none transition-all">
            </div>
            
            <button type="submit" 
                    class="w-full bg-[#FF6B00] text-white font-bold py-3 rounded-xl hover:opacity-90 transition-all shadow-lg shadow-[#FF6B00]/20 mt-4">
                Sign Up
            </button>
        </form>
        
        <p class="text-gray-500 text-center mt-6 text-sm font-medium">
            Already have an account? <a href="login.php" class="text-[#FF6B00] hover:underline">Login here</a>
        </p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>