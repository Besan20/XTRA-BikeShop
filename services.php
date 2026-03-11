<?php 
include 'db.php'; 
include 'includes/header.php'; 
?>
    <!-- Main Content -->
    <main class="flex-grow pt-20">
        <section class="bg-black py-24 px-4 lg:px-12 relative overflow-hidden">
            <div class="container mx-auto text-center mb-20">
                <h1 class="text-white text-5xl md:text-[60px] font-bold mb-6">
                    Our Popular <span class="text-[#FF6B00]">Bike Services</span>
                </h1>
                <p class="text-gray-400 max-w-2xl mx-auto text-lg leading-relaxed">
                    At Velocity Cycles, we take pride in delivering top notch services to keep your bike in peak condition.
                </p>
            </div>

            <div class="container mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-end">
                    
                    <div class="bg-[#111] rounded-[2rem] p-8 pt-16 relative group hover:bg-[#161616] transition-all duration-500 border border-white/5 text-center h-fit">
                        <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-24 h-24 bg-[#FF6B00] rounded-full flex items-center justify-center shadow-lg shadow-orange-500/20 group-hover:scale-110 transition-transform duration-500">
                            <i data-lucide="bike" class="w-12 h-12 text-black"></i>
                        </div>
                        <h3 class="text-white text-2xl font-bold mb-4">Tune-Up Packages</h3>
                        <p class="text-gray-400 leading-relaxed text-sm">
                            Want a bike that fits your style and performance goals? We offer custom builds using high-quality components.
                        </p>
                    </div>

                    <div class="bg-[#1a1a1a] rounded-[2rem] p-10 pt-20 relative group hover:bg-[#222] transition-all duration-500 border border-white/10 text-center shadow-2xl scale-105 z-10">
                        <div class="absolute -top-14 left-1/2 -translate-x-1/2 w-28 h-28 bg-[#FF6B00] rounded-full flex items-center justify-center shadow-xl shadow-orange-500/30 group-hover:scale-110 transition-transform duration-500">
                            <i data-lucide="hard-hat" class="w-14 h-14 text-black"></i>
                        </div>
                        <h3 class="text-white text-3xl font-bold mb-4">Checks & Setup</h3>
                        <p class="text-gray-300 leading-relaxed text-base">
                            Want a bike that fits your style and performance goals? We offer custom builds using high-quality components.
                        </p>
                    </div>

                    <div class="bg-[#111] rounded-[2rem] p-8 pt-16 relative group hover:bg-[#161616] transition-all duration-500 border border-white/5 text-center h-fit">
                        <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-24 h-24 bg-[#FF6B00] rounded-full flex items-center justify-center shadow-lg shadow-orange-500/20 group-hover:scale-110 transition-transform duration-500">
                            <i data-lucide="cog" class="w-12 h-12 text-black"></i>
                        </div>
                        <h3 class="text-white text-2xl font-bold mb-4">Chain Cleaning</h3>
                        <p class="text-gray-400 leading-relaxed text-sm">
                            Want a bike that fits your style and performance goals? We offer custom builds using high-quality components.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <section class="bg-black py-10 flex justify-center">
            <a href="#" class="bg-[#FF6B00] text-white font-bold py-4 px-10 rounded-full hover:bg-orange-600 transition-all flex items-center gap-2 group shadow-lg shadow-orange-500/20">
                Order your Services
                <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </section>

        <section class="bg-black pb-24 px-4 lg:px-12">
            <div class="container mx-auto bg-[#161616] rounded-[3rem] p-8 md:p-16 border border-white/5">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                    
                    <div class="space-y-8">
                        <div>
                            <h2 class="text-white text-5xl md:text-6xl font-bold mb-6 leading-tight">
                                Ride. Learn. <span class="text-[#FF6B00]">Connect.</span>
                            </h2>
                            <p class="text-gray-400 text-lg leading-relaxed max-w-md">
                                At Velocity Cycles, we take pride in delivering top notch services to keep your bike in peak condition.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-4">
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 bg-[#FF6B00] rounded-full flex items-center justify-center text-white shrink-0 group-hover:scale-110 transition-transform">
                                    <i data-lucide="check" class="w-6 h-6"></i>
                                </div>
                                <span class="text-white font-medium text-lg">Free test rides</span>
                            </div>
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 bg-[#FF6B00] rounded-full flex items-center justify-center text-white shrink-0 group-hover:scale-110 transition-transform">
                                    <i data-lucide="check" class="w-6 h-6"></i>
                                </div>
                                <span class="text-white font-medium text-lg">Expert repairs</span>
                            </div>
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 bg-[#FF6B00] rounded-full flex items-center justify-center text-white shrink-0 group-hover:scale-110 transition-transform">
                                    <i data-lucide="check" class="w-6 h-6"></i>
                                </div>
                                <span class="text-white font-medium text-lg">Custom builds</span>
                            </div>
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 bg-[#FF6B00] rounded-full flex items-center justify-center text-white shrink-0 group-hover:scale-110 transition-transform">
                                    <i data-lucide="check" class="w-6 h-6"></i>
                                </div>
                                <span class="text-white font-medium text-lg">Gear upgrades</span>
                            </div>
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 bg-[#FF6B00] rounded-full flex items-center justify-center text-white shrink-0 group-hover:scale-110 transition-transform">
                                    <i data-lucide="check" class="w-6 h-6"></i>
                                </div>
                                <span class="text-white font-medium text-lg">Electric bikes</span>
                            </div>
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 bg-[#FF6B00] rounded-full flex items-center justify-center text-white shrink-0 group-hover:scale-110 transition-transform">
                                    <i data-lucide="check" class="w-6 h-6"></i>
                                </div>
                                <span class="text-white font-medium text-lg">Free Shipping</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-6 pt-4">
                            <a href="#" class="bg-[#FF6B00] text-white font-bold py-4 px-10 rounded-2xl hover:bg-orange-600 transition-all shadow-lg">
                                See full details
                            </a>
                            <span class="text-gray-600 text-sm">Bike have different colors</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 h-full">
                        <div class="space-y-4">
                            <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=600" class="w-full h-64 object-cover rounded-[2rem]" alt="Riding">
                            <img src="https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?q=80&w=600" class="w-full h-80 object-cover rounded-[2rem]" alt="Splash">
                        </div>
                        <div class="space-y-4 pt-8">
                            <img src="https://images.unsplash.com/photo-1511994298241-608e28f14fde?q=80&w=600" class="w-full h-48 object-cover rounded-[2rem]" alt="Jump">
                            <img src="https://images.unsplash.com/photo-1444491741275-3747c53c99b4?q=80&w=600" class="w-full h-96 object-cover rounded-[2rem]" alt="Nature">
                        </div>
                    </div>

                </div>
            </div>
        </section>        

        <section class="bg-black py-10 px-4">
            <div class="faq-container max-w-4xl mx-auto space-y-4">
                
                <div class="faq-item bg-[#1a1a1a] rounded-2xl border border-white/5 overflow-hidden transition-all duration-300">
                    <button class="faq-btn w-full flex items-center justify-between p-6 outline-none">
                        <span class="faq-question text-white font-bold text-lg">What types of bikes do you sell?</span>
                        <i data-lucide="chevron-down" class="faq-icon text-white transition-transform duration-300"></i>
                    </button>
                    
                    <div class="faq-content max-h-0 opacity-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="px-6 pb-6 text-gray-400">
                            We offer a wide range of bikes including road bikes, mountain bikes, and electric bikes.
                        </div>
                    </div>
                </div>

            </div>
        </section>  
              
        <section class="bg-black py-20 px-4 lg:px-12">
            <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                
                <div class="rounded-[2.5rem] overflow-hidden shadow-2xl h-[600px]">
                    <img src="https://images.unsplash.com/photo-1471506480208-91b3a4cc78be?q=80&w=800" class="hero-arch w-full h-full object-cover">
                </div>

                <div class="faq-container bg-[#111] rounded-[2.5rem] p-8 md:p-12 border border-white/5 space-y-4">
                    
                    <div class="faq-item rounded-2xl bg-[#1a1a1a] border border-white/5 transition-all duration-500 overflow-hidden">
                        <button class="faq-btn w-full flex items-center justify-between p-6 text-left outline-none">
                            <span class="faq-question font-bold text-lg text-white transition-colors duration-300">What types of bikes do you sell?</span>
                            <i data-lucide="chevron-down" class="faq-icon text-white transition-all duration-500"></i>
                        </button>
                        <div class="faq-content max-h-0 opacity-0 overflow-hidden transition-all duration-500 ease-in-out">
                            <div class="px-6 pb-6 text-gray-300 font-medium leading-relaxed">
                                We offer a wide range of bikes including road bikes, mountain bikes, hybrid bikes, electric bikes, and kids' bikes.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item rounded-2xl bg-[#1a1a1a] border border-white/5 transition-all duration-500 overflow-hidden">
                        <button class="faq-btn w-full flex items-center justify-between p-6 text-left outline-none">
                            <span class="faq-question font-bold text-lg text-white transition-colors duration-300">Do you provide bike repair services?</span>
                            <i data-lucide="chevron-down" class="faq-icon text-white transition-all duration-500"></i>
                        </button>
                        <div class="faq-content max-h-0 opacity-0 overflow-hidden transition-all duration-500 ease-in-out">
                            <div class="px-6 pb-6 text-gray-300 font-medium leading-relaxed">
                                Yes, we provide full maintenance and repair services by expert mechanics to keep your ride smooth.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="bg-black px-4 lg:px-12 pb-20">
            <div class="container mx-auto">
                <div class="bg-[#ff6b00] rounded-[3rem] p-12 md:p-20 text-center relative overflow-hidden group">
                    <div class="relative z-10 space-y-8">
                        <h2 class="text-4xl md:text-6xl font-bold text-white leading-tight">
                            It's a great day for a ride.
                        </h2>
                        <p class="text-white/90 text-lg md:text-xl max-w-2xl mx-auto font-medium">
                            A bicycle, also called a pedal cycle, bike or cycle, is a human powered
                        </p>
                        <div class="pt-4">
                            <a href="#" class="inline-block bg-[#111] text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-black transition-all duration-300 transform hover:scale-105">
                                Explore Products
                            </a>
                        </div>
                    </div>

                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-20 -mt-20 blur-3xl transition-transform duration-700 group-hover:scale-150"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full -ml-20 -mb-20 blur-3xl transition-transform duration-700 group-hover:scale-150"></div>
                </div>
            </div>
        </section>        

    </main>

<?php include 'includes/footer.php'; ?>
