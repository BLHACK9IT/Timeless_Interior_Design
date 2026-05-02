@props(['phone' => '1234567890', 'message' => 'Hi! I am interested in your products.'])

<a href="https://wa.me/{{ $phone }}?text={{ urlencode($message) }}" 
   target="_blank"
   id="whatsapp-btn"
  
   class="fixed bottom-6 right-[-200px] bg-green-500  hover:bg-green-600 text-white px-5 py-3 rounded-full shadow-lg flex items-center gap-2 z-50 transition-all duration-500 transform">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
        <path d="M12 0C5.37 0 0 5.37 0 12c0 2.12.55 4.1 1.5 5.84L0 24l6.4-1.5A11.92 11.92 0 0012 24c6.63 0 12-5.37 12-12S18.63 0 12 0z"/>
    </svg>
    Chat on WhatsApp
</a>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const whatsappBtn = document.getElementById('whatsapp-btn');

    setTimeout(() => {
        whatsappBtn.style.right = '1.5rem';
    }, 800);
});
</script>
