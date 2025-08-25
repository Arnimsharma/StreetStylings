<footer class="footer bg-indigo-900 text-white">
    <div class="container mx-auto px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Branding and About -->
            <div>
                <a href="index.php" class="text-2xl font-bold text-white hover:text-fuchsia-500 transition-colors duration-300">Street Stylings</a>
                <p class="mt-4 text-gray-300 text-sm">Premium urban fashion for the modern trendsetter. Explore our curated collection of stylish t-shirts.</p>
            </div>

            <!-- Navigation Links -->
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="about.php" class="text-gray-300 hover:text-fuchsia-500 transition-colors duration-300">About Us</a></li>
                    <li><a href="contact.php" class="text-gray-300 hover:text-fuchsia-500 transition-colors duration-300">Contact</a></li>
                    <li><a href="terms.php" class="text-gray-300 hover:text-fuchsia-500 transition-colors duration-300">Terms of Service</a></li>
                    <li><a href="privacy.php" class="text-gray-300 hover:text-fuchsia-500 transition-colors duration-300">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Newsletter Signup -->
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Stay Updated</h3>
                <form action="subscribe.php" method="post" class="flex">
                    <input type="email" name="email" placeholder="Enter your email" class="w-full p-2 rounded-l-full text-gray-800 border-none focus:outline-none focus:ring-2 focus:ring-fuchsia-500">
                    <button type="submit" class="bg-fuchsia-500 text-white px-4 py-2 rounded-r-full hover:bg-fuchsia-600 transition-colors duration-300">Subscribe</button>
                </form>
            </div>

            <!-- Contact and Social -->
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Get in Touch</h3>
                <p class="text-gray-300 text-sm mb-2">Email: <a href="mailto:info@streetstylings.com" class="hover:text-fuchsia-500 transition-colors duration-300">info@streetstylings.com</a></p>
                <p class="text-gray-300 text-sm mb-4">Phone: <a href="tel:+1234567890" class="hover:text-fuchsia-500 transition-colors duration-300">+1 (234) 567-890</a></p>
                <div class="flex gap-4">
                    <a href="https://x.com/streetstylings" class="text-gray-300 hover:text-fuchsia-500 transition-colors duration-300"><i class="fab fa-x-twitter text-xl"></i></a>
                    <a href="https://instagram.com/streetstylings" class="text-gray-300 hover:text-fuchsia-500 transition-colors duration-300"><i class="fab fa-instagram text-xl"></i></a>
                    <a href="https://facebook.com/streetstylings" class="text-gray-300 hover:text-fuchsia-500 transition-colors duration-300"><i class="fab fa-facebook text-xl"></i></a>
                </div>
            </div>
        </div>
        <div class="mt-8 pt-8 border-t border-gray-700 text-center text-gray-300 text-sm">
            <p>© <?= date('Y') ?> Street Stylings. Demo store built with PHP + JSON. No real payments are processed.</p>
        </div>
    </div>
</footer>
<style>
    .footer {
        background: #1e3a8a;
        font-family: 'Inter', sans-serif;
    }
    .footer a:hover {
        transform: translateY(-2px);
        display: inline-block;
    }
    .footer input {
        background: #ffffff;
    }
    @media (max-width: 768px) {
        .footer .grid {
            grid-template-columns: 1fr;
            text-align: center;
        }
        .footer form {
            justify-content: center;
        }
        .footer .flex {
            justify-content: center;
        }
    }
</style>