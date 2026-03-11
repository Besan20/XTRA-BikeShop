<?php
include 'db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total_price = 0;

$query = "SELECT products.*, cart.quantity, cart.id AS cart_item_id 
          FROM cart 
          JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = '$user_id'";

$result = mysqli_query($conn, $query);
?>

<main class="bg-black min-h-screen py-20 px-4">
    <div class="container mx-auto max-w-5xl">
        <h1 class="text-4xl font-bold text-white mb-10 border-l-4 border-[#FF6B00] pl-4">Your Shopping Cart</h1>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-4">
                    <?php while ($row = mysqli_fetch_assoc($result)): 
                        $subtotal = $row['price'] * $row['quantity'];
                        $total_price += $subtotal;
                    ?>
                        <div class="bg-[#111] border border-white/5 p-4 rounded-2xl flex items-center gap-4 group">
                            <img src="<?php print $row['image']; ?>" class="w-24 h-24 object-contain bg-[#1a1a1a] rounded-xl" alt="Bike">
                            
                            <div class="flex-grow">
                                <h3 class="text-white font-bold text-lg"><?php print $row['name']; ?></h3>
                                <p class="text-gray-500 text-sm"><?php print $row['brand']; ?></p>
                                <div class="flex items-center gap-4 mt-2">
                                    <span class="text-[#FF6B00] font-bold">$<?php print $row['price']; ?></span>
                                    <span class="text-gray-400 text-sm">Qty: <?php print $row['quantity']; ?></span>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="text-white font-bold mb-2">$<?php print $subtotal; ?></p>
                                <a href="remove_from_cart.php?id=<?php print $row['id']; ?>" class="text-red-500 hover:text-red-400 text-sm underline">Remove</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="bg-[#111] border border-white/5 p-6 rounded-3xl h-fit sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-6">Order Summary</h2>
                    <div class="flex justify-between text-gray-400 mb-4">
                        <span>Subtotal</span>
                        <span>$<?php print $total_price; ?></span>
                    </div>
                    <div class="flex justify-between text-gray-400 mb-6">
                        <span>Shipping</span>
                        <span class="text-green-500">Free</span>
                    </div>
                    <hr class="border-white/10 mb-6">
                    <div class="flex justify-between text-white font-bold text-xl mb-8">
                        <span>Total</span>
                        <span class="text-[#FF6B00]">$<?php print $total_price; ?></span>
                    </div>
                    <a href="checkout.php" class="block w-full bg-[#FF6B00] text-center text-white font-bold py-4 rounded-xl hover:bg-orange-600 transition-all shadow-lg shadow-orange-500/20">
                        Proceed to Checkout
                    </a>
                </div>

            </div>
        <?php else: ?>
            <div class="text-center py-20 bg-[#111] rounded-3xl border border-dashed border-white/10">
                <i data-lucide="shopping-bag" class="w-16 h-16 text-gray-600 mx-auto mb-4"></i>
                <p class="text-gray-400 text-xl">Your cart is empty.</p>
                <a href="index.php" class="text-[#FF6B00] mt-4 inline-block hover:underline">Go shopping now</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>