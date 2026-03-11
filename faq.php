<?php 
include 'db.php'; 
include 'includes/header.php'; 

$faq_query = "SELECT * FROM faqs ORDER BY id ASC";
$faq_result = mysqli_query($conn, $faq_query);

$form_success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_question'])) {
    $name = mysqli_real_escape_string($conn, $_POST['user_name']);
    $email = mysqli_real_escape_string($conn, $_POST['user_email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $full_message = "Subject: $subject | Message: $msg";
    $query = "INSERT INTO messages (name, email, department, message) VALUES ('$name', '$email', '$dept', '$full_message')";
    
    if (mysqli_query($conn, $query)) {
        $form_success = true;
    }
}
?>

    <main class="bg-black py-10 px-4 lg:px-12 min-h-screen">

        <section class="pt-40 pb-20 overflow-hidden">
            <div class="container mx-auto px-4 lg:px-12">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
                    
                    <div class="lg:w-1/2 space-y-8">
                        <div class="space-y-4">
                            <h1 class="text-5xl lg:text-7xl font-bold tracking-tight text-white">
                                Common <span class="text-[#FF6B00]">Questions</span>
                            </h1>
                            <p class="text-gray-400 text-lg max-w-lg leading-relaxed">
                                Please read questions bellow and if you can not find your answer please send us your question, we will answer you as soon as possible.
                            </p>
                        </div>

                        <div class="flex items-center gap-4 group">
                            <div class="w-12 h-12 rounded-full bg-[#1a1a1a] flex items-center justify-center border border-white/10 group-hover:bg-[#FF6B00] transition-colors duration-300">
                                <i data-lucide="help-circle" class="w-6 h-6 text-[#FF6B00] group-hover:text-white"></i>
                            </div>
                            <span class="text-xl font-bold text-white uppercase tracking-widest">F.A.Qs</span>
                        </div>
                    </div>

                    <div class="lg:w-1/2 relative">
                        <div class="relative bg-[#FF6B00] rounded-[3rem] p-12 lg:p-20 shadow-2xl transform rotate-[-2deg] flex flex-col items-center justify-center min-h-[400px]">
                            <div class="absolute -top-10 -right-10 w-32 h-32 bg-[#FF6B00] border-[8px] border-black rounded-full flex items-center justify-center shadow-xl">
                                <i data-lucide="bike" class="w-16 h-16 text-black"></i>
                            </div>
                            <div class="text-center transform rotate-[2deg]">
                                <h2 class="text-black text-5xl lg:text-7xl font-black leading-none uppercase italic">
                                    “BIKE<br>
                                    SHOP<br>
                                    FAQ
                                </h2>
                            </div>
                            <div class="absolute -bottom-6 left-12 w-12 h-12 bg-[#FF6B00] transform rotate-45"></div>
                        </div>
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[#FF6B00]/20 blur-[120px] -z-10"></div>
                    </div>

                </div>
            </div>
        </section>

        <section class="pb-24">
            <div class="container mx-auto px-4 lg:px-12">
                
                <?php if ($form_success): ?>
                    <div class="mb-10 bg-green-500/10 border border-green-500 text-green-500 p-6 rounded-2xl text-center font-bold">
                        Message sent! We will answer your question soon.
                    </div>
                <?php endif; ?>

                <div class="flex flex-col lg:flex-row gap-8 items-start">
                    
                    <div class="lg:w-2/3 w-full space-y-4">
                        <?php 
                        if (mysqli_num_rows($faq_result) > 0) {
                            $first = true;
                            while ($faq = mysqli_fetch_assoc($faq_result)) {
                                if ($first) {
                                    ?>
                                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-white/10">
                                        <button class="w-full px-8 py-6 flex items-center justify-between text-left group">
                                            <span class="text-[#FF6B00] font-bold text-lg"><?php print $faq['question']; ?></span>
                                            <i data-lucide="chevron-up" class="w-5 h-5 text-[#FF6B00]"></i>
                                        </button>
                                        <div class="px-8 pb-8 text-gray-700 leading-relaxed">
                                            <?php print $faq['answer']; ?>
                                        </div>
                                    </div>
                                    <?php
                                    $first = false;
                                } else {
                                    ?>
                                    <div class="bg-[#111] rounded-2xl border border-white/5 hover:border-[#FF6B00]/30 transition-colors">
                                        <button class="w-full px-8 py-6 flex items-center justify-between text-left group">
                                            <span class="text-white font-bold text-lg group-hover:text-[#FF6B00] transition-colors"><?php print $faq['question']; ?></span>
                                            <i data-lucide="chevron-down" class="w-5 h-5 text-gray-500 group-hover:text-[#FF6B00]"></i>
                                        </button>
                                    </div>
                                    <?php
                                }
                            }
                        } else {
                            print "<p class='text-gray-500'>No questions found.</p>";
                        }
                        ?>
                    </div>

                    <div class="lg:w-1/3 w-full bg-[#111] rounded-[2.5rem] p-8 border border-white/5 shadow-2xl">
                        <form action="faq.php" method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-500 uppercase ml-2">Your Name (*)</label>
                                    <input type="text" name="user_name" required class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-[#FF6B00] transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-500 uppercase ml-2">Your Email (*)</label>
                                    <input type="email" name="user_email" required class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-[#FF6B00] transition-colors">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-500 uppercase ml-2">Subject</label>
                                <input type="text" name="subject" class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-[#FF6B00] transition-colors">
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-500 uppercase ml-2">Department</label>
                                <div class="relative">
                                    <select name="department" class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-4 text-white appearance-none focus:outline-none focus:border-[#FF6B00] transition-colors cursor-pointer">
                                        <option value="Business">Business Department</option>
                                        <option value="Support">Support Department</option>
                                        <option value="Sales">Sales Department</option>
                                    </select>
                                    <i data-lucide="chevron-down" class="absolute right-5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none"></i>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-500 uppercase ml-2">Your Question</label>
                                <textarea name="message" rows="4" required class="w-full bg-[#1a1a1a] border border-white/5 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-[#FF6B00] transition-colors resize-none"></textarea>
                            </div>

                            <button type="submit" name="send_question" class="w-full bg-[#FF6B00] hover:bg-orange-600 text-white font-bold py-4 rounded-2xl transition-all shadow-lg shadow-orange-500/20 active:scale-[0.98]">
                                Send Message
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </section>
    </main>
    
<?php include 'includes/footer.php'; ?>