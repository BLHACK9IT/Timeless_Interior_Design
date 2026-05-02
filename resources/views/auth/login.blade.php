<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login | {{ config('app.name', 'Timeless Home Design') }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-gray-100 min-h-screen flex items-center justify-center p-6">

  <div class="w-full max-w-md bg-gray-800/70 border border-gray-700 rounded-2xl shadow-2xl backdrop-blur-sm">
    <div class="p-8">
      <h1 class="text-3xl font-extrabold text-orange-500 text-center mb-2">Welcome Back</h1>
      <p class="text-center text-gray-400 mb-6">Sign in to manage your designs and collections.</p>

      <!-- flash -->
      @if(session('success'))
        <div class="flash-message transition-all duration-500 mb-4 px-4 py-2 rounded-lg bg-green-600 text-black/90 text-sm font-semibold">
          {{ session('success') }}
        </div>
      @endif

      {{-- Show top-level session error (e.g., redirected message) only when coming from shop.
           Validation errors are shown inline next to each field below. --}}
      @if(session('error') && \Illuminate\Support\Str::contains(url()->previous(), '/shop'))
        <div class="flash-message transition-all duration-500 mb-4 px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold">
          {{ session('error') }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
        @csrf

        <label class="block">
          <span class="text-sm text-gray-300">Email</span>
          <input
            name="email"
            type="email"
            {{-- value="{{ old('email') }}"  --}}
            required
            autofocus
            class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-900 border border-gray-700 focus:border-orange-500 outline-none"
            placeholder="you@example.com"
          />
          @error('email') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
        </label>

        <label class="block relative">
          <span class="text-sm text-gray-300">Password</span>
          <input
            name="password"
            id="password"
            type="password"
            required
            class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-900 border border-gray-700 focus:border-orange-500 outline-none"
            placeholder="••••••••"
          />
          <button type="button" id="togglePassword" class="absolute right-3 top-9 text-gray-400 hover:text-gray-200">
            👁
          </button>
          @error('password') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
        </label>

        <div class="flex items-center justify-between text-sm">
          <label class="inline-flex items-center gap-2 text-gray-400">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded bg-gray-700 text-orange-500" />
            Remember me
          </label>

         <a href="{{ route('password.request') }}" class="text-orange-500 hover:underline">Forgot password?</a>
        </div>

        <button type="submit" class="w-full mt-2 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-gray-900 font-semibold transition">
          Login
        </button>
      </form>

      <p class="text-center text-gray-400 mt-6 text-sm">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-orange-400 hover:underline">Create one</a>
      </p>
    </div>
  </div>

  <script>
    // show/hide password
    const pw = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    if(toggle && pw) {
      toggle.addEventListener('click', () => {
        if (pw.type === 'password') { pw.type = 'text'; toggle.textContent = '🙈'; }
        else { pw.type = 'password'; toggle.textContent = '👁'; }
      });
    }

    // auto-dismiss flash messages after 5 seconds (fade then remove)
    (function() {
      const flashes = document.querySelectorAll('.flash-message');
      if (!flashes || flashes.length === 0) return;

      setTimeout(() => {
        flashes.forEach(el => {
          // add classes to transition out (Tailwind)
          el.classList.add('opacity-0', 'max-h-0', 'p-0', 'overflow-hidden');
          // remove from DOM after transition finishes
          setTimeout(() => {
            if (el && el.parentNode) el.parentNode.removeChild(el);
          }, 600);
        });
      }, 5000);
    })();
  </script>
</body>
</html>
