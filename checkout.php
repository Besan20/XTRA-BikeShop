<?php 
include 'db.php'; 
include 'includes/header.php'; 

$msg = "";
$p_name = $_GET['item'] ?? 'General Inquiry';

if (isset($_POST['order'])) {
    $c_name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $item = $_POST['product'];

    $sql = "INSERT INTO orders (product_name, customer_name, phone, address) 
            VALUES ('$item', '$c_name', '$phone', '$address')";
    
    if (mysqli_query($conn, $sql)) {
        $msg = "Order sent successfully! We will call you soon.";
    }
}
?>

<main class="pt-40 pb-20 bg-black min-h-screen">
    <div class="container mx-auto px-4 max-w-lg">
        <form method="POST" class="bg-[#1a1a1a] p-10 rounded-[2.5rem] border border-white/5">
            <h2 class="text-white text-3xl font-bold mb-6 text-center">Complete <span class="text-[#FF6B00]">Order</span></h2>
            
            <?php if($msg != "") echo "<p class='text-green-500 mb-6 text-center font-bold'>$msg</p>"; ?>

            <input type="text" name="product" value="<?php echo $p_name; ?>" readonly class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 text-[#FF6B00] font-bold outline-none">
            <input type="text" name="name" placeholder="Your Full Name" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 text-white outline-none">
            <input type="text" name="phone" placeholder="Phone Number" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-4 text-white outline-none">
            <textarea name="address" placeholder="Delivery Address" required class="w-full bg-black border border-white/10 p-4 rounded-xl mb-6 text-white outline-none"></textarea>
            
            <button name="order" class="w-full bg-[#FF6B00] py-4 rounded-xl font-bold text-white hover:bg-orange-600 transition">Confirm Order</button>
        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>