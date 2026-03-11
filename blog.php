<?php 
include 'db.php'; 
include 'includes/header.php'; 
?>

    <!-- Main Content -->
    <main class="bg-black py-10 px-4 lg:px-12 min-h-screen">
        <div class="container mx-auto">
            
            <div class="mb-12">
                <nav class="flex items-center space-x-2 text-gray-400 text-sm mb-4 bg-[#111] w-fit px-4 py-2 rounded-xl border border-white/5">
                    <i data-lucide="home" class="w-4 h-4"></i>
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    <span class="text-white font-medium">Blog</span>
                </nav>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <div class="lg:col-span-8 space-y-12">
                    
                    <article class="group bg-[#111] rounded-[2.5rem] border border-white/5 overflow-hidden transition-all duration-500 hover:border-primary/20">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6">
                            <div class="relative rounded-[2rem] overflow-hidden h-[300px]">
                                <img src="https://images.unsplash.com/photo-1444491741275-3747c53c99b4?q=80&w=800" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                                    <div class="bg-primary p-4 rounded-full text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                        <i data-lucide="link" class="w-6 h-6"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col justify-center space-y-4">
                                <h2 class="text-2xl md:text-3xl font-bold text-white leading-tight hover:text-primary transition-colors cursor-pointer">
                                    Top 7 Must have Accessories for Every Cyclist
                                </h2>
                                <div class="flex items-center space-x-3">
                                    <img src="https://i.pravatar.cc/100?img=32" class="w-10 h-10 rounded-full border border-primary/20">
                                    <div>
                                        <p class="text-white text-sm font-bold">Tutorial</p>
                                        <p class="text-gray-500 text-xs">10 June 2024</p>
                                    </div>
                                </div>
                                <p class="text-gray-400 leading-relaxed line-clamp-3">
                                    Quisque velit nisi, pretium ut lacinia in, elementum id enim. Donec sollicitudin molestie malesuada. Pellentesque in ipsum id orci porta...
                                </p>
                                <a href="#" class="flex items-center space-x-2 text-white bg-white/5 w-fit px-6 py-3 rounded-full hover:bg-primary transition-all duration-300 group/btn">
                                    <i data-lucide="chevron-right" class="w-4 h-4 text-primary group-hover/btn:text-white transition-colors"></i>
                                    <span class="font-bold">Read More</span>
                                </a>
                            </div>
                        </div>
                    </article>

                    <article class="group bg-[#111] rounded-[2.5rem] border border-white/5 overflow-hidden transition-all duration-500 hover:border-primary/20">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6">
                            <div class="relative rounded-[2rem] overflow-hidden h-[300px]">
                                <img src="https://images.unsplash.com/photo-1444491741275-3747c53c99b4?q=80&w=800" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                                    <div class="bg-primary p-4 rounded-full text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                        <i data-lucide="link" class="w-6 h-6"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col justify-center space-y-4">
                                <h2 class="text-2xl md:text-3xl font-bold text-white leading-tight hover:text-primary transition-colors cursor-pointer">
                                    How to Choose the Perfect Bike for Your Lifestyle
                                </h2>
                                <div class="flex items-center space-x-3">
                                    <img src="https://i.pravatar.cc/100?img=44" class="w-10 h-10 rounded-full border border-primary/20">
                                    <div>
                                        <p class="text-white text-sm font-bold">Interview</p>
                                        <p class="text-gray-500 text-xs">10 June 2024</p>
                                    </div>
                                </div>
                                <p class="text-gray-400 leading-relaxed line-clamp-3">
                                    Quisque velit nisi, pretium ut lacinia in, elementum id enim. Donec sollicitudin molestie malesuada. Pellentesque in ipsum id orci porta...
                                </p>
                                <a href="#" class="flex items-center space-x-2 text-white bg-white/5 w-fit px-6 py-3 rounded-full hover:bg-primary transition-all duration-300 group/btn">
                                    <i data-lucide="chevron-right" class="w-4 h-4 text-primary group-hover/btn:text-white transition-colors"></i>
                                    <span class="font-bold">Read More</span>
                                </a>
                            </div>
                        </div>
                    </article>

                    <div class="flex items-center justify-center space-x-4 pt-10">
                        <a href="#" class="w-12 h-12 flex items-center justify-center rounded-full bg-primary text-white font-bold transition-all">1</a>
                        <a href="#" class="w-12 h-12 flex items-center justify-center rounded-full bg-white/5 text-white font-bold hover:bg-primary transition-all">2</a>
                        <a href="#" class="w-12 h-12 flex items-center justify-center rounded-full bg-white/5 text-white font-bold hover:bg-primary transition-all">
                            <i data-lucide="chevrons-right" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>

                <aside class="lg:col-span-4 space-y-8">
                    
                    <div class="bg-[#111] rounded-[2rem] p-8 border border-white/5">
                        <h3 class="text-xl font-bold text-white mb-6 border-b border-white/5 pb-4">Search in Blog</h3>
                        <div class="relative">
                            <input type="text" placeholder="Search ..." class="w-full bg-[#1a1a1a] border border-white/5 rounded-full py-4 px-6 text-white outline-none focus:border-primary transition-all">
                            <button class="absolute right-2 top-2 bottom-2 bg-primary text-white px-6 rounded-full font-bold hover:bg-white hover:text-black transition-all">
                                Search
                            </button>
                        </div>
                    </div>

                    <div class="bg-[#111] rounded-[2rem] p-8 border border-white/5">
                        <h3 class="text-xl font-bold text-white mb-6 border-b border-white/5 pb-4">Tags Cloud</h3>
                        <div class="flex flex-wrap gap-2">
                            <a href="#" class="bg-[#1a1a1a] text-gray-400 px-4 py-2 rounded-lg text-sm hover:bg-primary hover:text-white transition-all">article</a>
                            <a href="#" class="bg-[#1a1a1a] text-gray-400 px-4 py-2 rounded-lg text-sm hover:bg-primary hover:text-white transition-all">computer</a>
                            <a href="#" class="bg-[#1a1a1a] text-gray-400 px-4 py-2 rounded-lg text-sm hover:bg-primary hover:text-white transition-all">famous</a>
                            <a href="#" class="bg-[#1a1a1a] text-gray-400 px-4 py-2 rounded-lg text-sm hover:bg-primary hover:text-white transition-all">learn</a>
                            <a href="#" class="bg-[#1a1a1a] text-gray-400 px-4 py-2 rounded-lg text-sm hover:bg-primary hover:text-white transition-all">photography</a>
                            <a href="#" class="bg-[#1a1a1a] text-gray-400 px-4 py-2 rounded-lg text-sm hover:bg-primary hover:text-white transition-all">wordpress</a>
                            <a href="#" class="bg-[#1a1a1a] text-gray-400 px-4 py-2 rounded-lg text-sm hover:bg-primary hover:text-white transition-all">WP</a>
                        </div>
                    </div>

                    <div class="bg-[#111] rounded-[2rem] p-8 border border-white/5">
                        <h3 class="text-xl font-bold text-white mb-6 border-b border-white/5 pb-4">Ads</h3>
                        <div class="rounded-2xl overflow-hidden relative group">
                            <img src="https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?q=80&w=800" class="w-full h-[400px] object-cover opacity-50">
                            <div class="absolute inset-0 flex items-center justify-center p-6 text-center">
                                <h4 class="text-2xl font-bold text-white">Advertisement !</h4>
                            </div>
                        </div>
                    </div>

                </aside>
            </div>
        </div>
    </main>
    
<?php include 'includes/footer.php'; ?>
