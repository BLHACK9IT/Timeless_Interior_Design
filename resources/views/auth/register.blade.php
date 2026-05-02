<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Register | {{ config('app.name', 'Timeless Home Design') }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-gray-100 min-h-screen flex items-center justify-center p-6">

  <div class="w-full max-w-md bg-gray-800/70 border border-gray-700 rounded-2xl shadow-2xl backdrop-blur-sm">
    <div class="p-8">
      <h1 class="text-3xl font-extrabold text-orange-500 text-center mb-2">Create an account</h1>
      <p class="text-center text-gray-400 mb-6">Sign up to start saving your designs and collections.</p>

      @if(session('success'))
        <div class="flash-message transition-all duration-500 mb-4 px-4 py-2 rounded-lg bg-green-600 text-black/90 text-sm font-semibold">
          {{ session('success') }}
        </div>
      @endif

      @if($errors->any())
        <div class="flash-message transition-all duration-500 mb-4 px-4 py-2 rounded-lg bg-red-700 text-white text-sm">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
        @csrf

        <label class="block">
          <span class="text-sm text-gray-300">Full name</span>
          <input
            name="name"
            type="text"
            value="{{ old('name') }}"
            required
            autofocus
            class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-900 border border-gray-700 focus:border-orange-500 outline-none"
            placeholder="Your full name"
          />
          @error('name') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
        </label>

        <label class="block">
          <span class="text-sm text-gray-300">Email</span>
          <input
            name="email"
            type="email"
            value="{{ old('email') }}"
            required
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
          @error('password') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
        </label>

        <label class="block">
          <span class="text-sm text-gray-300">Confirm Password</span>
          <input
            name="password_confirmation"
            type="password"
            required
            class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-900 border border-gray-700 focus:border-orange-500 outline-none"
            placeholder="••••••••"
          />
        </label>

        <button type="submit" class="w-full mt-2 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-gray-900 font-semibold transition">
          Register
        </button>
      </form>

      <p class="text-center text-gray-400 mt-6 text-sm">
        Already have an account?
        <a href="{{ route('login') }}" class="text-orange-400 hover:underline">Sign in</a>
      </p>
    </div>
  </div>

  <script>
    // auto-dismiss flash messages after 5 seconds (fade then remove)
    (function() {
      const flashes = document.querySelectorAll('.flash-message');
      if (!flashes || flashes.length === 0) return;

      setTimeout(() => {
        flashes.forEach(el => {
          el.classList.add('opacity-0', 'max-h-0', 'p-0', 'overflow-hidden');
          setTimeout(() => {
            if (el && el.parentNode) el.parentNode.removeChild(el);
          }, 600);
        });
      }, 5000);
    })();
  </script>
</body>
</html>
