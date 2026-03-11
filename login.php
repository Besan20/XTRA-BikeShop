<?php
session_start(); 
include 'db.php';
include 'includes/header.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'] ?? 'customer';

        if ($_SESSION['role'] == 'admin') {
            print "<script>window.location.href='admin_dashboard.php';</script>";
        } else {
            print "<script>window.location.href='shop.php';</script>";
        }
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<main class="bg-black min-h-screen flex items-center justify-center px-4">
    <div class="bg-[#111] p-8 rounded-[2rem] border border-white/5 w-full max-w-md shadow-2xl">
        <h2 class="text-3xl font-bold text-white mb-6 text-center">Login</h2>
        
        <?php if($error): ?>
            <p class="text-red-500 mb-4 text-center bg-red-500/10 py-2 rounded-lg"><?php print $error; ?></p>
        <?php endif; ?>
        
        <form method="POST" class="space-y-4">
            <div>
                <input type="text" name="username" placeholder="Username" required 
                       class="w-full bg-[#1a1a1a] border border-white/10 rounded-xl px-4 py-3 text-white focus:border-primary outline-none transition-all">
            </div>
            <div>
                <input type="password" name="password" placeholder="Password" required 
                       class="w-full bg-[#1a1a1a] border border-white/10 rounded-xl px-4 py-3 text-white focus:border-primary outline-none transition-all">
            </div>
            
            <button type="submit" 
                    class="w-full bg-primary text-white font-bold py-3 rounded-xl hover:bg-primary/90 transition-all shadow-lg shadow-primary/20">
                Login
            </button>
        </form>
        
        <p class="text-gray-500 text-center mt-6 text-sm font-medium">
            New here? <a href="register.php" class="text-primary hover:underline">Create account</a>
        </p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>