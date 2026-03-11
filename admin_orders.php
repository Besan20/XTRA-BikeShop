<?php
session_start();
include 'db.php';
include 'includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'customer'"))['count'];

$orders_result = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");
?>

<main class="bg-black min-h-screen py-10 px-4 lg:px-12">
    <div class="container mx-auto">
        
        <div class="flex items-center gap-4 mb-10">
            <div class="w-12 h-12 bg-[#FF6B00] rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/20">
                <i data-lucide="layout-dashboard" class="text-white w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tighter">Admin Dashboard</h1>
                <p class="text-gray-500 text-xs uppercase tracking-widest font-bold">Manage your store operations</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-[#111] p-6 rounded-[2rem] border border-white/5 flex items-center gap-6">
                <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-500">
                    <i data-lucide="bike" class="w-7 h-7"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Products</p>
                    <h3 class="text-2xl font-black text-white"><?php print $total_products; ?></h3>
                </div>
            </div>

            <div class="bg-[#111] p-6 rounded-[2rem] border border-white/5 flex items-center gap-6 border-b-2 border-b-[#FF6B00]">
                <div class="w-14 h-14 bg-orange-500/10 rounded-2xl flex items-center justify-center text-[#FF6B00]">
                    <i data-lucide="shopping-bag" class="w-7 h-7"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Total Orders</p>
                    <h3 class="text-2xl font-black text-white"><?php print $total_orders; ?></h3>
                </div>
            </div>

            <div class="bg-[#111] p-6 rounded-[2rem] border border-white/5 flex items-center gap-6">
                <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center text-green-500">
                    <i data-lucide="users" class="w-7 h-7"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Customers</p>
                    <h3 class="text-2xl font-black text-white"><?php print $total_users; ?></h3>
                </div>
            </div>
        </div>

        <div class="bg-[#111] rounded-[2.5rem] border border-white/5 overflow-hidden">
            <div class="p-8 border-b border-white/5 flex justify-between items-center">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <i data-lucide="list-ordered" class="text-[#FF6B00] w-5 h-5"></i>
                    Recent Orders
                </h2>
                <button class="text-xs font-bold text-[#FF6B00] hover:underline">Refresh List</button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-500 text-[10px] uppercase font-black tracking-widest border-b border-white/5">
                            <th class="p-6">Order ID</th>
                            <th class="p-6">Customer Details</th>
                            <th class="p-6">Product & Qty</th>
                            <th class="p-6">Status</th>
                            <th class="p-6">Date</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if (mysqli_num_rows($orders_result) > 0): ?>
                            <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                                <tr class="border-b border-white/[0.02] hover:bg-white/[0.01] transition-colors">
                                    <td class="p-6 font-bold text-white">#<?php print $order['id']; ?></td>
                                    <td class="p-6">
                                        <div class="text-white font-bold"><?php print $order['customer_name']; ?></div>
                                        <div class="text-gray-500 text-xs"><?php print $order['phone']; ?> | <?php print $order['address']; ?></div>
                                    </td>
                                    <td class="p-6">
                                        <span class="text-gray-300"><?php print $order['product_name']; ?></span>
                                        <span class="ml-2 bg-[#FF6B00]/10 text-[#FF6B00] px-2 py-0.5 rounded text-[10px] font-bold">x<?php print $order['quantity']; ?></span>
                                    </td>
                                    <td class="p-6">
                                        <span class="bg-green-500/10 text-green-500 px-3 py-1 rounded-full text-[10px] font-bold">
                                            <?php print $order['status']; ?>
                                        </span>
                                    </td>
                                    <td class="p-6 text-gray-500 text-xs">
                                        <?php print date('M d, Y', strtotime($order['order_date'])); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="p-20 text-center text-gray-600">No orders found in database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<?php include 'includes/footer.php'; ?>