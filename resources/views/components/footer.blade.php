<footer class="bg-gray-900 text-gray-400 border-t border-gray-700/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand Column -->
            <div class="md:col-span-2">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="text-2xl font-bold">
                        <span class="text-orange-400">Timeless</span>
                        <span class="text-white">Design</span>
                    </div>
                </div>
                <p class="text-gray-400 leading-relaxed max-w-md">
                    Transforming spaces with timeless elegance and innovative design. 
                    We create environments that inspire and reflect your unique style.
                </p>
                <div class="flex space-x-4 mt-6">
                    <a href="#" class="text-gray-400 hover:text-orange-400 transition-colors duration-300">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-orange-400 transition-colors duration-300">
                        <i class="fab fa-pinterest text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-orange-400 transition-colors duration-300">
                        <i class="fab fa-linkedin text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-orange-400 transition-colors duration-300">
                        <i class="fab fa-facebook text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('user.home') }}" class="hover:text-orange-400 transition-colors duration-300">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.shop.index') }}" class="hover:text-orange-400 transition-colors duration-300">
                            Shop
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.home') }}#about" class="hover:text-orange-400 transition-colors duration-300">
                            About Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.home') }}#services" class="hover:text-orange-400 transition-colors duration-300">
                            Services
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-white font-semibold mb-4">Contact Us</h3>
                <ul class="space-y-3">
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-map-marker-alt text-orange-400 mt-1"></i>
                        <span class="text-sm">123 Design Street, Creative City</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-phone text-orange-400"></i>
                        <span class="text-sm">+1 (555) 123-4567</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-envelope text-orange-400"></i>
                        <span class="text-sm">hello@timelessdesign.com</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-clock text-orange-400"></i>
                        <span class="text-sm">Mon-Fri: 9AM-6PM</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-700/50 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} Timeless Home Design. All rights reserved.
            </p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="text-gray-500 hover:text-orange-400 text-sm transition-colors duration-300">
                    Privacy Policy
                </a>
                <a href="#" class="text-gray-500 hover:text-orange-400 text-sm transition-colors duration-300">
                    Terms of Service
                </a>
                <a href="#" class="text-gray-500 hover:text-orange-400 text-sm transition-colors duration-300">
                    Cookie Policy
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Include Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>