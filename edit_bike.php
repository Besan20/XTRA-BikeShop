<?php
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$bike = null;

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
    $bike = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "UPDATE products SET 
            name = '$name', 
            brand = '$brand', 
            price = '$price', 
            image = '$image', 
            description = '$description' 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?msg=updated");
        exit();
    } else {
        $message = "Error updating bike: " . mysqli_error($conn);
    }
}

if (!$bike) {
    die("Bike not found.");
}

include 'includes/header.php';
?>

<main class="container mx-auto px-4 py-12 max-w-3xl">
    <a href="admin_dashboard.php" class="inline-flex items-center gap-2 text-gray-500 hover:text-white mb-8 transition-colors font-bold text-sm">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Dashboard
    </a>

    <div class="bg-white/5 p-8 md:p-12 rounded-[3rem] border border-white/5 backdrop-blur-md shadow-2xl">
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-black italic uppercase tracking-tighter">Edit <span class="text-[#FF6B00]">Bike</span></h1>
            <p class="text-gray-400 mt-2 font-medium">Update product information for <span class="text-white"><?php print $bike['name']; ?></span></p>
        </div>

        <?php if ($message !== ""): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-500 p-4 rounded-2xl mb-8 text-center font-bold">
                <?php print $message; ?>
            </div>
        <?php endif; ?>

        <form action="edit_bike.php" method="POST" class="space-y-6">
            <input type="hidden" name="id" value="<?php print $bike['id']; ?>">

            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Bike Model Name</label>
                <input type="text" name="name" required value="<?php print $bike['name']; ?>"
                       class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Brand</label>
                    <input type="text" name="brand" required value="<?php print $bike['brand']; ?>"
                           class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Price ($)</label>
                    <input type="number" step="0.01" name="price" required value="<?php print $bike['price']; ?>"
                           class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Image URL</label>
                <div class="flex gap-4 items-center">
                    <input type="url" name="image" required value="<?php print $bike['image']; ?>"
                           class="flex-1 bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white">
                    <img src="<?php print $bike['image']; ?>" class="w-14 h-14 rounded-xl object-cover border border-white/10" alt="Preview">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-4">Description</label>
                <textarea name="description" rows="4" 
                          class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:border-[#FF6B00] transition-all text-white resize-none"><?php print $bike['description']; ?></textarea>
            </div>

            <button type="submit" class="w-full bg-white text-black py-5 rounded-2xl font-black uppercase tracking-widest hover:bg-[#FF6B00] hover:text-white transition-all shadow-xl flex justify-center items-center gap-2 mt-4">
                <i data-lucide="save" class="w-5 h-5"></i> Save Changes
            </button>
        </form>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'includes/footer.php'; ?>