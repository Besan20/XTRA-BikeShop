<?php 
include 'db.php'; 
include 'includes/header.php'; 

$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['user_name']);
    $email = mysqli_real_escape_string($conn, $_POST['user_email']);
    $phone = mysqli_real_escape_string($conn, $_POST['user_phone']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $message = mysqli_real_escape_string($conn, $_POST['user_message']);

    $query = "INSERT INTO messages (name, email, phone, department, message) 
              VALUES ('$name', '$email', '$phone', '$dept', '$message')";
    
    if (mysqli_query($conn, $query)) {
        $success = true;
    }
}
?>

<main class="bg-black py-10 px-4 lg:px-12 min-h-screen">
    <section class="py-20 bg-black text-white border-t border-white/5">
        <div class="container mx-auto px-4 lg:px-12">
            
            <?php if ($success): ?>
                <div class="mb-10 bg-green-500/10 border border-green-500 text-green-500 p-6 rounded-3xl text-center font-bold animate-bounce">
                    Thank you! Your message has been received. We will contact you soon.
                </div>
            <?php endif; ?>

            <div class="flex flex-col lg:flex-row gap-12 items-stretch">
                
                <div class="w-full lg:w-1/3 min-h-[400px] rounded-[2.5rem] overflow-hidden border border-white/5 relative group">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3305.733248043701!2d-118.2436849!3d34.0522342!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2c648fa1ad3ad%3A0x54521274aec049d!2sLos%20Angeles%2C%20CA!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus" 
                        class="w-full h-full grayscale invert contrast-[1.2] opacity-80 group-hover:opacity-100 transition-opacity duration-500" 
                        style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                    <div class="absolute inset-0 pointer-events-none shadow-[inset_0_0_100px_rgba(0,0,0,0.5)]"></div>
                </div>

                <div class="w-full lg:w-1/3 flex flex-col justify-center space-y-8">
                    <div class="flex items-start gap-6 group">
                        <div class="w-14 h-14 rounded-full bg-[#FF6B00] flex items-center justify-center shrink-0 shadow-lg shadow-orange-500/20">
                            <i data-lucide="map-pin" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-1">Address</h4>
                            <p class="text-gray-400 font-medium">#2245, Los Angeles, CA</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-6 group">
                        <div class="w-14 h-14 rounded-full bg-[#FF6B00] flex items-center justify-center shrink-0 shadow-lg shadow-orange-500/20">
                            <i data-lucide="phone" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-1">Phone</h4>
                            <p class="text-gray-400 font-medium">+1 (800) 333 4455</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-6 group">
                        <div class="w-14 h-14 rounded-full bg-[#FF6B00] flex items-center justify-center shrink-0 shadow-lg shadow-orange-500/20">
                            <i data-lucide="share-2" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-1">Social Media</h4>
                            <p class="text-gray-400 font-medium">@xtra_theme_bike</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-6 group">
                        <div class="w-14 h-14 rounded-full bg-[#FF6B00] flex items-center justify-center shrink-0 shadow-lg shadow-orange-500/20">
                            <i data-lucide="mail" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-1">Support</h4>
                            <p class="text-gray-400 font-medium">support@yourwebsite.com</p>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-1/3 bg-[#111] rounded-[2.5rem] p-8 border border-white/5 shadow-2xl self-start">
                    <h2 class="text-4xl font-bold text-white mb-8">Contact <span class="text-[#FF6B00]">Us</span></h2>
                    <form action="contact.php" method="POST" class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-gray-500 uppercase ml-2">Your Name (*)</label>
                                <input type="text" name="user_name" required class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-3 text-white focus:outline-none focus:border-[#FF6B00] transition-colors">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-gray-500 uppercase ml-2">Your Email (*)</label>
                                <input type="email" name="user_email" required class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-3 text-white focus:outline-none focus:border-[#FF6B00] transition-colors">
                            </div>
                        </div>
                        
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-500 uppercase ml-2">Phone</label>
                            <input type="text" name="user_phone" class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-3 text-white focus:outline-none focus:border-[#FF6B00] transition-colors">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-500 uppercase ml-2">Department</label>
                            <select name="department" class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-3 text-white focus:outline-none focus:border-[#FF6B00] transition-colors appearance-none cursor-pointer">
                                <option value="Business">Business Department</option>
                                <option value="Technical">Technical Support</option>
                                <option value="Sales">Sales</option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-500 uppercase ml-2">Your Question</label>
                            <textarea name="user_message" rows="4" required class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-3 text-white focus:outline-none focus:border-[#FF6B00] transition-colors resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-[#FF6B00] hover:bg-orange-600 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-orange-500/20 active:scale-[0.98] uppercase tracking-widest text-sm">
                            Submit
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>