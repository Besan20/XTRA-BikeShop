<?php
include 'db.php'; 
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
?>

<main class="container mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
        <div>
            <h1 class="text-5xl font-black italic uppercase tracking-tighter italic">
                Control <span class="text-[#FF6B00]">Panel</span>
            </h1>
            <p class="text-gray-500 mt-2 font-medium">Manage your shop inventory and orders</p>
        </div>
        <div class="flex gap-4">
            <a href="add_bike.php" class="bg-[#FF6B00] text-white px-8 py-4 rounded-2xl font-bold hover:bg-orange-600 transition-all flex items-center gap-2 shadow-lg shadow-orange-600/20">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> Add New Bike
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/5 backdrop-blur-sm">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Total Products</p>
                    <?php 
                    $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
                    $data = mysqli_fetch_assoc($res);
                    ?>
                    <p class="text-4xl font-black mt-2"><?php print $data['total']; ?></p>
                </div>
                <div class="p-3 bg-orange-500/10 rounded-2xl"><i data-lucide="package" class="text-[#FF6B00]"></i></div>
            </div>
        </div>

        <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/5 backdrop-blur-sm">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Pending Orders</p>
                    <p class="text-4xl font-black mt-2 text-[#FF6B00]">5</p>
                </div>
                <div class="p-3 bg-orange-500/10 rounded-2xl"><i data-lucide="shopping-bag" class="text-[#FF6B00]"></i></div>
            </div>
        </div>

        <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/5 backdrop-blur-sm">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Store Status</p>
                    <p class="text-4xl font-black mt-2 text-green-500">Live</p>
                </div>
                <div class="p-3 bg-green-500/10 rounded-2xl"><i data-lucide="activity" class="text-green-500"></i></div>
            </div>
        </div>
    </div>

    <div class="bg-white/5 rounded-[3rem] border border-white/5 overflow-hidden">
        <div class="p-8 border-b border-white/5 flex justify-between items-center">
            <h2 class="text-xl font-bold">Current Inventory</h2>
            <span class="text-sm text-gray-500 font-bold">Showing all bikes</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 text-xs uppercase tracking-widest">
                        <th class="px-8 py-6 font-bold">Product</th>
                        <th class="px-8 py-6 font-bold">Brand</th>
                        <th class="px-8 py-6 font-bold">Price</th>
                        <th class="px-8 py-6 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php
                    $products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($products)):
                    ?>
                    <tr class="group hover:bg-white/[0.02] transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <img src="<?php print $row['image']; ?>" class="w-12 h-12 rounded-xl object-cover border border-white/10" alt="">
                                <span class="font-bold text-sm"><?php print $row['name']; ?></span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-sm text-gray-400"><?php print $row['brand']; ?></td>
                        <td class="px-8 py-6 font-bold text-[#FF6B00]">$<?php print $row['price']; ?></td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="edit_bike.php?id=<?php print $row['id']; ?>" class="p-2 hover:bg-blue-500/20 text-blue-400 rounded-lg transition-all"><i data-lucide="edit-3" class="w-4 h-4"></i></a>
                                <a href="delete_bike.php?id=<?php print $row['id']; ?>" class="p-2 hover:bg-red-500/20 text-red-400 rounded-lg transition-all" onclick="return confirm('Are you sure?')"><i data-lucide="trash-2" class="w-4 h-4"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
    lucide.createIcons();
</script>

<?php include 'includes/footer.php'; ?>