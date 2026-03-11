<?php
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO products (name, brand, price, image, description) 
            VALUES ('$name', '$brand', '$price', '$image', '$description')";

    if (mysqli_query($conn, $sql)) {
        $message = "Bike added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

include 'includes/header.php';
?>

<main class="container mx-auto px-4 py-12 max-w-3xl">
    <a href="admin_dashboard.php" class="inline-flex items-center gap-2 text-gray-500 hover:text-white mb-8 transition-colors font-bold text-sm">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Dashboard
    </a>

    <div class="bg-white/5 p-8 md:p-12 rounded-[3rem] border border-white/5 backdrop-blur-md shadow-2xl">
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-black italic uppercase tracking-tighter">Add New <span class="text-[#FF6B00]">Bike</span></h1>
            <p class="text-gray-500 mt-2 font-medium">Fill the details to expand your inventory</p>
        </div>

        <?php if ($message !== ""): ?>
            <div class="bg-green-500/10 border border-green-500/20 text-green-500 p-4 rounded-2xl mb-8 text-center font-bold">
                <?php print $message; ?>
            </div>
        <?php endif; ?>

        <form action="add_bike.php" method="POST" class="space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Bike Model Name</label>
                <input type="text" name="name" required placeholder="e.g. Speedster X1" 
                       class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white placeholder:text-gray-600">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Brand</label>
                    <input type="text" name="brand" required placeholder="e.g. Trek" 
                           class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Price ($)</label>
                    <input type="number" step="0.01" name="price" required placeholder="999.00" 
                           class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Image URL</label>
                <input type="url" name="image" required placeholder="https://image-link.com/bike.jpg" 
                       class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Description</label>
                <textarea name="description" rows="4" placeholder="Describe the bike features..." 
                          class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white resize-none"></textarea>
            </div>

            <button type="submit" class="w-full bg-[#FF6B00] text-white py-5 rounded-2xl font-black uppercase tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-orange-600/20 flex justify-center items-center gap-2 mt-4">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> Confirm & Add Product
            </button>
        </form>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'includes/footer.php'; ?>