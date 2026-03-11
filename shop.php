<?php 
session_start(); 
include 'db.php'; 
include 'includes/header.php'; 

$brand_query = "SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != ''";
$brand_result = mysqli_query($conn, $brand_query);

$selected_brand = isset($_GET['brand']) ? $_GET['brand'] : '';
$query = "SELECT * FROM products";

if ($selected_brand != '' && $selected_brand != 'all') {
    $safe_brand = mysqli_real_escape_string($conn, $selected_brand);
    $query .= " WHERE brand = '$safe_brand'";
}

$result = mysqli_query($conn, $query);
$total_items = mysqli_num_rows($result);
?>

<main class="bg-black py-10 px-4 lg:px-12 min-h-screen">
    <div class="container mx-auto">
        
        <div class="mb-10 space-y-6">
            <h1 class="text-4xl font-bold text-white tracking-tighter">Shop</h1>
            
            <div class="flex flex-wrap items-center justify-between gap-4 bg-[#111] p-4 rounded-2xl border border-white/5">
                <div class="text-gray-400 text-sm">Showing <?php print $total_items; ?> results</div>
                
                <div class="flex items-center space-x-4">
                    <form method="GET" action="shop.php">
                        <select name="brand" onchange="this.form.submit()" class="bg-[#1a1a1a] text-white text-sm rounded-xl px-4 py-2 border border-white/5 outline-none focus:border-[#FF6B00] cursor-pointer">
                            <option value="all">All Brands</option>
                            <?php 
                            if ($brand_result) {
                                while($row = mysqli_fetch_assoc($brand_result)) {
                                    $brand_name = $row['brand'];
                                    $selected = ($selected_brand == $brand_name) ? 'selected' : '';
                                    print "<option value='$brand_name' $selected>$brand_name</option>";
                                }
                            }
                            ?>
                        </select>
                    </form>

                    <select class="bg-[#1a1a1a] text-white text-sm rounded-xl px-4 py-2 border border-white/5 outline-none focus:border-[#FF6B00]">
                        <option>Default Sorting</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if ($total_items > 0): ?>
                <?php while($product = mysqli_fetch_assoc($result)): ?>
                    <div class="bg-[#111] rounded-[2.5rem] border border-white/5 overflow-hidden group transition-all hover:border-[#FF6B00]/30">
                        <div class="relative h-72 bg-[#1a1a1a] flex items-center justify-center p-8 overflow-hidden">
                            <img src="<?php print $product['image']; ?>" class="w-full h-auto object-contain transition-transform duration-500 group-hover:scale-110" alt="Bike">
                        </div>
                        
                        <div class="p-6 space-y-3">
                            <h3 class="text-lg font-bold text-white"><?php print $product['name']; ?></h3>
                            <p class="text-[#FF6B00] text-[10px] font-bold uppercase tracking-widest">Brand: <?php print $product['brand']; ?></p>
                            <p class="text-gray-500 text-xs line-clamp-2 h-8"><?php print $product['description']; ?></p>
                            
                            <div class="flex items-center justify-between pt-4 border-t border-white/5">
                                <span class="text-white text-xl font-bold">$<?php print number_format($product['price'], 2); ?></span>
                                
                                <a href="add_to_cart.php?id=<?php print $product['id']; ?>" 
                                   class="bg-[#1a1a1a] text-white p-3 rounded-xl hover:bg-[#FF6B00] transition-all duration-300">
                                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-20 text-gray-500">
                    <i data-lucide="search-x" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
                    <p>No products found for this brand.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>