<?php 
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php'; 
include 'includes/header.php'; 

$message = "";

if (isset($_POST['add_faq'])) {
    $q = $_POST['question'];
    $a = $_POST['answer'];
    $sql = "INSERT INTO faqs (question, answer) VALUES ('$q', '$a')";
    if (mysqli_query($conn, $sql)) { $message = "FAQ added successfully"; }
}

if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $img = $_POST['image'];
    $desc = $_POST['desc'];
    $sql = "INSERT INTO products (name, price, image, description) VALUES ('$name', '$price', '$img', '$desc')";
    if (mysqli_query($conn, $sql)) { $message = "Product added successfully"; }
}
?>

<main class="pt-32 pb-20 bg-black text-white min-h-screen">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="flex justify-between items-center mb-12">
            <h1 class="text-3xl font-bold text-[#FF6B00]">Admin Dashboard</h1>
            <a href="logout.php" class="bg-red-600 px-6 py-2 rounded-full font-bold text-sm">Logout</a>
        </div>
        
        <?php if($message != "") echo "<p class='mb-8 p-4 bg-green-600 rounded-xl text-center font-bold'>$message</p>"; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <form method="POST" class="bg-[#1a1a1a] p-8 rounded-[2rem] border border-white/5 shadow-2xl">
                <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <i data-lucide="help-circle" class="text-[#FF6B00]"></i> Add FAQ
                </h2>
                <input type="text" name="question" placeholder="Question" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 outline-none focus:border-[#FF6B00]">
                <textarea name="answer" placeholder="Answer" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 outline-none focus:border-[#FF6B00] h-32"></textarea>
                <button name="add_faq" class="w-full bg-[#FF6B00] py-4 rounded-xl font-bold hover:bg-orange-600 transition">Save Question</button>
            </form>

            <form method="POST" class="bg-[#1a1a1a] p-8 rounded-[2rem] border border-white/5 shadow-2xl">
                <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="text-[#FF6B00]"></i> Add Product
                </h2>
                <input type="text" name="name" placeholder="Bike Name" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 outline-none focus:border-[#FF6B00]">
                <input type="number" name="price" placeholder="Price" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 outline-none focus:border-[#FF6B00]">
                <input type="text" name="image" placeholder="Image Name (e.g. bike1.png)" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 outline-none focus:border-[#FF6B00]">
                <textarea name="desc" placeholder="Description" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 outline-none focus:border-[#FF6B00] h-32"></textarea>
                <button name="add_product" class="w-full bg-[#FF6B00] py-4 rounded-xl font-bold hover:bg-orange-600 transition">Save Product</button>
            </form>
        </div>

        <section class="bg-[#1a1a1a] p-8 rounded-[2rem] border border-white/5 shadow-2xl">
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <i data-lucide="shopping-bag" class="text-[#FF6B00]"></i> Customer Orders
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-500 border-b border-white/10">
                            <th class="pb-4 font-medium">Customer</th>
                            <th class="pb-4 font-medium">Product</th>
                            <th class="pb-4 font-medium">Phone</th>
                            <th class="pb-4 font-medium">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        $orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
                        if(mysqli_num_rows($orders) > 0) {
                            while($order = mysqli_fetch_assoc($orders)) {
                                ?>
                                <tr>
                                    <td class="py-4 font-bold"><?php echo $order['customer_name']; ?></td>
                                    <td class="py-4 text-[#FF6B00] font-bold"><?php echo $order['product_name']; ?></td>
                                    <td class="py-4 text-gray-300"><?php echo $order['phone']; ?></td>
                                    <td class="py-4 text-sm text-gray-500"><?php echo date('M d, H:i', strtotime($order['order_date'])); ?></td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='4' class='py-10 text-center text-gray-600'>No orders yet.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>