<?php 
include 'db.php'; 
include 'includes/header.php'; 
$query = "SELECT * FROM products LIMIT 6";
$result = mysqli_query($conn, $query);
?>
<!-- Main Content -->
    <main class="flex-grow pt-0 overflow-x-hidden">
        <div class="animate-fadeIn">
            <!-- Hero Section -->
            <section class="relative bg-[#111] min-h-screen flex items-center overflow-hidden">
              
              <!-- Background Arch (Right Side) -->
              <div class="absolute top-0 right-0 w-[55%] h-full z-0 hidden lg:block">
                  <div class="w-full h-full bg-gray-800 relative overflow-hidden rounded-l-[300px] shadow-2xl">
                      <img src="https://images.unsplash.com/photo-1519681393798-38e43269d877?q=80&w=2000&auto=format&fit=crop" 
                           class="w-full h-full object-cover opacity-60 mix-blend-overlay" alt="Landscape">
                      <div class="absolute inset-0 bg-gradient-to-r from-[#111] via-transparent to-transparent"></div>
                  </div>
              </div>

              <div class="container mx-auto px-4 lg:px-12 relative z-10 w-full">
                <div class="flex flex-col lg:flex-row items-center justify-between">
                  
                  <!-- Left Content -->
                  <div class="w-full lg:w-[45%] mt-24 lg:mt-0 text-center lg:text-left">
                    <h1 class="text-4xl lg:text-7xl font-bold text-white leading-[1.1] mb-6 font-serif tracking-tight">
                      XTRA Bicycle is not just a <br />
                      <span class="text-[#FF6B00]">Regular Bicycle</span>
                    </h1>
                    
                    <p class="text-gray-400 text-lg mb-8 max-w-md mx-auto lg:mx-0 font-light">
                      A bicycle, also called a pedal cycle, bike or cycle, is a human-powered or motor-powered assisted.
                    </p>
                    
                    <div class="flex items-center justify-center lg:justify-start gap-2 mb-8">
                        <span class="text-3xl font-bold text-white relative top-[-8px]">$</span>
                        <span class="text-6xl font-bold text-white">1749</span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-6 items-center justify-center lg:justify-start">
                      <a href="shop.html" class="bg-[#FF6B00] hover:bg-orange-600 text-white px-8 py-4 rounded-full font-bold text-sm transition-all shadow-lg hover:shadow-orange-500/40 transform hover:scale-105">
                        See full details
                      </a>
                      <span class="text-gray-500 text-sm">Bike have different colors</span>
                    </div>
                  </div>
                  
                  <!-- Right Visual (Bike) -->
                  <div class="w-full lg:w-[55%] relative mt-12 lg:mt-0 h-[500px] lg:h-[800px] flex items-center justify-center">
                     <!-- The Bike Image -->
                     <img 
                      src="https://images.unsplash.com/photo-1571068316344-75bc76f77890?q=80&w=1200&auto=format&fit=crop" 
                      alt="XTRA Electric Bike" 
                      class="relative z-10 w-full h-auto max-w-[120%] object-contain transform scale-110 lg:translate-x-10 drop-shadow-2xl"
                      style="filter: drop-shadow(0 20px 30px rgba(0,0,0,0.5));"
                    />

                    <!-- Hotspot: Seat -->
                    <div class="absolute top-[35%] left-[25%] lg:left-[35%] z-20 flex items-center gap-3 group cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center hotspot">
                             <div class="w-3 h-3 bg-white rounded-full"></div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-lg text-sm text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-2 group-hover:translate-y-0">
                            Comfortable Seat
                        </div>
                    </div>

                    <!-- Hotspot: Wheels -->
                    <div class="absolute bottom-[25%] right-[20%] z-20 flex flex-row-reverse items-center gap-3 group cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center hotspot">
                             <div class="w-3 h-3 bg-white rounded-full"></div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-lg text-sm text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-2 group-hover:translate-y-0">
                            High-Quality Wheels
                        </div>
                    </div>

                  </div>
                </div>
              </div>
            </section>

             <!-- Premium Features Section (Revolution) -->
            <section class="bg-black py-24 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-full lg:w-1/2 h-96 z-0 pointer-events-none">
                    <div class="relative w-full h-full lg:w-3/4 ml-auto">
                        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=1000" 
                            class="w-full h-full object-cover opacity-30" alt="Mountain Background" />
                        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/90 to-black"></div>
                        <div class="absolute inset-0 bg-gradient-to-l from-transparent via-black/90 to-black"></div>
                    </div>
                </div>

                <div class="container mx-auto px-4 lg:px-12 relative z-10">
                    <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
                    
                        <div class="w-full lg:w-1/2 flex justify-center">
                            <img 
                                src="https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?auto=format&fit=crop&q=80&w=1200" 
                                alt="XTRA Revolution Bike" 
                                class="w-full h-auto max-w-lg object-contain transform hover:scale-105 transition-transform duration-700 drop-shadow-[0_10px_30px_rgba(255,107,0,0.3)]"
                            /> 
                        </div>

                        <div class="w-full lg:w-1/2">
                            <h2 class="text-4xl lg:text-6xl font-bold text-white mb-8 leading-tight font-sans">
                            XTRA Bicycle — <br/> <span class="text-[#FF6B00]">It's a Revolution</span>
                            </h2>
                            
                            <p class="text-gray-400 mb-12 text-lg leading-relaxed max-w-xl">
                            Experience the pinnacle of cycling technology. Our XTRA Series combines aerodynamic engineering with a high-torque motor to redefine your daily commute.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                            <div class="flex items-center gap-4 group cursor-pointer">
                                    <div class="w-12 h-12 rounded-full border border-[#FF6B00] flex items-center justify-center text-[#FF6B00] shrink-0 group-hover:bg-[#FF6B00] group-hover:text-black transition-all duration-300">
                                        <i data-lucide="check" class="w-6 h-6"></i>
                                    </div>
                                    <span class="text-white font-medium text-lg">Free test rides</span>
                            </div>
                            <div class="flex items-center gap-4 group cursor-pointer">
                                    <div class="w-12 h-12 rounded-full border border-[#FF6B00] flex items-center justify-center text-[#FF6B00] shrink-0 group-hover:bg-[#FF6B00] group-hover:text-black transition-all duration-300">
                                        <i data-lucide="check" class="w-6 h-6"></i>
                                    </div>
                                    <span class="text-white font-medium text-lg">Expert repairs</span>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
             <!-- Features Section -->
            <section class="py-16 bg-[#1a1a1a] border-t border-gray-800">
                <div class="container mx-auto px-4 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="flex items-start space-x-4 p-4 hover:bg-[#222] rounded-lg transition-colors group">
                        <div class="text-[#FF6B00] p-3 bg-white/5 rounded-full group-hover:bg-[#FF6B00] group-hover:text-white transition-colors">
                            <i data-lucide="truck" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-lg mb-1">Free Shipping</h4>
                            <p class="text-gray-400 text-sm">On all orders over $100</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4 p-4 hover:bg-[#222] rounded-lg transition-colors group">
                        <div class="text-[#FF6B00] p-3 bg-white/5 rounded-full group-hover:bg-[#FF6B00] group-hover:text-white transition-colors">
                            <i data-lucide="shield-check" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-lg mb-1">Secure Payment</h4>
                            <p class="text-gray-400 text-sm">100% secure payment</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4 p-4 hover:bg-[#222] rounded-lg transition-colors group">
                        <div class="text-[#FF6B00] p-3 bg-white/5 rounded-full group-hover:bg-[#FF6B00] group-hover:text-white transition-colors">
                            <i data-lucide="clock" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-lg mb-1">24/7 Support</h4>
                            <p class="text-gray-400 text-sm">Dedicated support</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4 p-4 hover:bg-[#222] rounded-lg transition-colors group">
                        <div class="text-[#FF6B00] p-3 bg-white/5 rounded-full group-hover:bg-[#FF6B00] group-hover:text-white transition-colors">
                            <i data-lucide="credit-card" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-lg mb-1">Money Back</h4>
                            <p class="text-gray-400 text-sm">30 day guarantee</p>
                        </div>
                    </div>
                </div>
                </div>
            </section>

            <section class="bg-black pt-16 pb-4 border-t border-gray-900">
                <div class="container mx-auto px-4 lg:px-8">
                    <div class="bg-[#FF6B00] rounded-[50px] py-16 px-8 md:px-16 text-center shadow-2xl transform hover:scale-[1.01] transition-transform duration-500 max-w-[1100px] mx-auto">
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 font-serif">It's a great day for a ride.</h2>
                        <p class="text-white text-lg md:text-xl mb-10 max-w-2xl mx-auto opacity-90 font-sans">
                            A bicycle, also called a pedal cycle, bike or cycle, is a human powered.
                        </p>
                        <a href="shop.html" class="inline-block bg-black text-white font-bold py-4 px-10 rounded-full hover:bg-gray-900 hover:scale-105 transition-all duration-300 shadow-lg uppercase tracking-wide text-sm">
                            Explore Products
                        </a>
                    </div>
                </div>
            </section>

            <section class="bg-black h-[280px] relative overflow-hidden flex items-center justify-center">
                <div class="absolute inset-0 flex items-center opacity-15">
                    <div class="animate-scroll-text">
                        <span class="text-[150px] md:text-[200px] font-bold uppercase text-transparent whitespace-nowrap px-8 font-sans text-outline">
                            Meet Our Bestsellers &nbsp; Meet Our Bestsellers &nbsp;
                        </span>
                        <span class="text-[150px] md:text-[200px] font-bold uppercase text-transparent whitespace-nowrap px-8 font-sans text-outline">
                            Meet Our Bestsellers &nbsp; Meet Our Bestsellers &nbsp;
                        </span>
                    </div>
                </div>
                <div class="relative z-10 text-center">
                    <h2 class="text-5xl md:text-[60px] font-bold text-white leading-tight">
                        Meet our <span class="text-[#FF6B00]">Bestsellers</span>
                    </h2>
                </div>
            </section>

            <!-- Popular Products Preview -->
            <section class="bg-black pb-24 px-4 lg:px-12">
                <div class="container mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5">
                        
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM products LIMIT 6");
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <div class="bg-[#111] rounded-[2rem] p-6 relative overflow-hidden group hover:bg-[#161616] transition-all duration-500 border border-white/5">
                                
                                <div class="relative h-64 mb-6 flex items-center justify-center">
                                    <div class="absolute inset-0 bg-[#1a1a1a] rounded-tr-[5rem] rounded-bl-[2rem] transition-transform group-hover:scale-95 duration-700"></div>
                                    <img src="<?php print $row['image']; ?>" 
                                        alt="<?php print $row['name']; ?>" 
                                        class="relative z-10 w-full h-44 object-contain transform group-hover:-rotate-6 transition-transform duration-500">
                                </div>

                                <div class="relative z-10">
                                    <h3 class="text-white text-xl font-bold mb-1 group-hover:text-[#FF6B00] transition-colors">
                                        <?php print $row['name']; ?>
                                    </h3>
                                    <p class="text-gray-500 text-sm mb-4 font-source">
                                        <?php print $row['brand']; ?>
                                    </p>

                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <span class="text-[#FF6B00] text-2xl font-bold">
                                                $<?php print $row['price']; ?>
                                            </span>
                                        </div>

                                        <a href="add_to_cart.php?id=<?php print $row['id']; ?>" 
                                        class="bg-white/5 hover:bg-[#FF6B00] text-white p-3 rounded-xl transition-all group/btn">
                                            <i data-lucide="shopping-cart" class="w-5 h-5 group-hover/btn:scale-110"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php 
                        }  
                        ?>

                    </div>
                </div>
            </section>            
        </div>
    </main>

<?php include 'includes/footer.php'; ?>
