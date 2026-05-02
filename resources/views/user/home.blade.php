<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Timeless Home Design | Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    html {
      scroll-behavior: smooth;
    }
    
    /* Elegant fade-in animations */
    .fade-up {
      opacity: 0;
      transform: translateY(40px);
      transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .fade-up.visible {
      opacity: 1;
      transform: translateY(0);
    }
    
    /* Gradient text effect */
    .gradient-text {
      background: linear-gradient(135deg, #f97316 0%, #fdba74 50%, #fed7aa 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    /* Elegant card hover effects */
    .service-card {
      background: linear-gradient(145deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.1);
      transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .service-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 20px 40px rgba(249, 115, 22, 0.2);
      border-color: rgba(249, 115, 22, 0.3);
    }
    
    /* Floating animation */
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(5deg); }
    }
    
    .floating-element {
      animation: float 6s ease-in-out infinite;
    }
    
    /* Gradient background */
    .gradient-bg {
      background: linear-gradient(135deg, 
        rgba(17, 24, 39, 1) 0%,
        rgba(31, 41, 55, 1) 25%,
        rgba(55, 65, 81, 1) 50%,
        rgba(31, 41, 55, 1) 75%,
        rgba(17, 24, 39, 1) 100%
      );
    }
    
    /* Glow effect */
    .glow {
      box-shadow: 0 0 40px rgba(249, 115, 22, 0.3);
    }
  </style>
</head>

<body class="bg-gray-900 text-gray-100 min-h-screen font-sans overflow-x-hidden relative gradient-bg">

  <!-- Floating Navbar -->
  <x-navbar />

  <!-- Hero Section -->
  <section id="home" class="relative text-center py-32 px-6 overflow-hidden min-h-screen flex items-center justify-center">
    <!-- Animated gradient orbs -->
    <div class="absolute w-80 h-80 bg-orange-500/20 rounded-full blur-3xl top-10 left-10 floating-element"></div>
    <div class="absolute w-96 h-96 bg-purple-500/10 rounded-full blur-3xl bottom-10 right-10 floating-element" style="animation-delay: 2s;"></div>
    <div class="absolute w-64 h-64 bg-amber-500/15 rounded-full blur-3xl top-1/2 left-1/3 floating-element" style="animation-delay: 4s;"></div>

    <div class="relative z-10 max-w-4xl mx-auto fade-up">
      <div class="mb-8">
        <span class="text-orange-400 bg-orange-500/20 px-4 py-2 rounded-full text-sm font-semibold backdrop-blur-sm border border-orange-500/30">
          ✨ Premium Interior Design
        </span>
      </div>
      
      <h1 class="text-6xl md:text-7xl font-extrabold mb-8 leading-tight">
        <span class="gradient-text">Redefining</span><br>
        <span class="text-white">Luxury Living</span>
      </h1>
      
      <p class="text-gray-300 text-xl md:text-2xl leading-relaxed mb-12 max-w-3xl mx-auto">
        Transform your space with timeless elegance crafted by 
        <span class="text-orange-400 font-semibold">Timeless Home Design</span>. 
        Where innovation meets sophistication.
      </p>
      
      <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
        <a href="#shop" class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold px-10 py-4 rounded-full text-lg transition-all transform hover:scale-105 glow shadow-2xl flex items-center gap-3">
          <i class="fas fa-sparkles"></i>
          Explore Collections
        </a>
        <a href="#services" class="border border-orange-500 text-orange-400 hover:bg-orange-500/10 font-semibold px-10 py-4 rounded-full text-lg transition-all transform hover:scale-105 backdrop-blur-sm">
          Our Services
        </a>
      </div>
    </div>
    
    <!-- Scroll indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 fade-up" style="animation-delay: 1s;">
      <div class="flex flex-col items-center text-orange-400/60">
        <span class="text-sm mb-2">Scroll to explore</span>
        <i class="fas fa-chevron-down animate-bounce"></i>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="py-20 px-6 fade-up">
    <div class="max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
      <div class="service-card rounded-2xl p-8">
        <div class="text-4xl text-orange-400 mb-4">🏆</div>
        <h3 class="text-2xl font-bold text-white mb-2">500+</h3>
        <p class="text-gray-400">Projects Completed</p>
      </div>
      <div class="service-card rounded-2xl p-8">
        <div class="text-4xl text-orange-400 mb-4">⭐</div>
        <h3 class="text-2xl font-bold text-white mb-2">98%</h3>
        <p class="text-gray-400">Client Satisfaction</p>
      </div>
      <div class="service-card rounded-2xl p-8">
        <div class="text-4xl text-orange-400 mb-4">🎨</div>
        <h3 class="text-2xl font-bold text-white mb-2">50+</h3>
        <p class="text-gray-400">Design Awards</p>
      </div>
      <div class="service-card rounded-2xl p-8">
        <div class="text-4xl text-orange-400 mb-4">🌍</div>
        <h3 class="text-2xl font-bold text-white mb-2">15+</h3>
        <p class="text-gray-400">Countries Served</p>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="py-20 px-6 fade-up">
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-5xl font-bold mb-6">
          <span class="gradient-text">Crafting Dreams</span>
          <span class="text-white"> Into Reality</span>
        </h2>
        <p class="text-gray-300 text-xl max-w-3xl mx-auto leading-relaxed">
          At <span class="text-orange-400 font-semibold">Timeless Home Design</span>, we blend innovation, sustainability, and elegance to create living spaces that reflect your identity. Every design is a story — your story — told through texture, light, and emotion.
        </p>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section id="services" class="py-20 px-6 fade-up">
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-5xl font-bold mb-6">
          <span class="text-white">Our</span>
          <span class="gradient-text"> Expertise</span>
        </h2>
        <p class="text-gray-300 text-xl max-w-2xl mx-auto">
          Discover our comprehensive range of design services tailored to bring your vision to life
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <div class="service-card rounded-2xl p-8 group">
          <div class="text-5xl mb-6 text-orange-400 group-hover:scale-110 transition-transform duration-300">🏠</div>
          <h3 class="text-2xl font-bold text-white mb-4">Interior Design</h3>
          <p class="text-gray-300 leading-relaxed">Sculpting spaces with harmony, luxury, and the touch of modern artistry. From concept to completion, we create environments that inspire.</p>
        {{--  <div class="mt-6 pt-6 border-t border-gray-700">
            <span class="text-orange-400 text-sm font-semibold">Learn More →</span>
          </div>--}}
        </div>

        <div class="service-card rounded-2xl p-8 group">
          <div class="text-5xl mb-6 text-orange-400 group-hover:scale-110 transition-transform duration-300">🏛️</div>
          <h3 class="text-2xl font-bold text-white mb-4">Exterior Design</h3>
          <p class="text-gray-300 leading-relaxed">Where architectural dreams meet timeless visual perfection. Create stunning first impressions that last a lifetime.</p>
        {{--  <div class="mt-6 pt-6 border-t border-gray-700">
            <span class="text-orange-400 text-sm font-semibold">Learn More →</span>
          </div>--}}
        </div>

        <div class="service-card rounded-2xl p-8 group">
          <div class="text-5xl mb-6 text-orange-400 group-hover:scale-110 transition-transform duration-300">🛋️</div>
          <h3 class="text-2xl font-bold text-white mb-4">Custom Furniture</h3>
          <p class="text-gray-300 leading-relaxed">Designed with soul — handcrafted pieces that define your signature style. Each piece tells your unique story.</p>
        {{--  <div class="mt-6 pt-6 border-t border-gray-700">
            <span class="text-orange-400 text-sm font-semibold">Learn More →</span>
          </div>--}}
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-20 px-6 fade-up">
    <div class="max-w-4xl mx-auto text-center service-card rounded-3xl p-12 glow">
      <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Ready to Transform Your Space?</h2>
      <p class="text-gray-300 text-xl mb-10 max-w-2xl mx-auto">
        Let's create something extraordinary together. Your dream space is just a conversation away.
      </p>
      <div class="flex flex-col sm:flex-row gap-6 justify-center">
        <button class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold px-12 py-4 rounded-full text-lg transition-all transform hover:scale-105 glow">
          Start Your Project
        </button>
        <button class="border border-orange-500 text-orange-400 hover:bg-orange-500/10 font-semibold px-12 py-4 rounded-full text-lg transition-all transform hover:scale-105">
          Book Consultation
        </button>
      </div>
    </div>
  </section>

  <!-- Floating WhatsApp Button -->
 <x-whats-app-button />

  <!-- Footer -->
  <x-footer />

  <!-- Scroll to top button -->
  <button id="scrollToTop" class="fixed bottom-20 right-8 bg-orange-500 hover:bg-orange-600 text-white p-3 rounded-full shadow-2xl transition-all transform hover:scale-110 opacity-0 invisible transition-opacity duration-300">
    <i class="fas fa-chevron-up"></i>
  </button>

  <script>
    // Scroll animations
    document.addEventListener('DOMContentLoaded', () => {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
          }
        });
      }, { threshold: 0.1 });

      document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

      // Scroll to top button
      const scrollToTopBtn = document.getElementById('scrollToTop');
      
      window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
          scrollToTopBtn.classList.remove('opacity-0', 'invisible');
          scrollToTopBtn.classList.add('opacity-100', 'visible');
        } else {
          scrollToTopBtn.classList.remove('opacity-100', 'visible');
          scrollToTopBtn.classList.add('opacity-0', 'invisible');
        }
      });

      scrollToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    });
  </script>

</body>
</html>