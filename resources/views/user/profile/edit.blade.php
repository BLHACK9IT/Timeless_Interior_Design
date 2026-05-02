<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Profile | {{ config('app.name', 'Timeless Home Design') }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}</style>
</head>
<body class="bg-gray-50 min-h-screen">
  <x-navbar />

  <div class="max-w-4xl mx-auto py-16 px-4">
    <div class="bg-white shadow rounded-lg p-8">
      <h2 class="text-2xl font-semibold mb-4">Your Profile</h2>

      @if(session('success'))
        <div class="mb-4 px-4 py-2 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('user.profile.update') }}">
        @csrf
        @method('PUT')
        <h3 class="text-lg font-medium mb-2">Personal Information</h3>
        <div class="form-grid mb-6">
          <div>
            <label class="block text-sm font-medium text-gray-700">Full name</label>
            <input name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full px-3 py-2 border rounded" />
            @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input value="{{ $user->email }}" disabled class="mt-1 w-full px-3 py-2 border rounded bg-gray-100" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Phone</label>
            <input name="phone" value="{{ old('phone', $user->profile->phone ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Address</label>
            <input name="address" value="{{ old('address', $user->profile->address ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">City</label>
            <input name="city" value="{{ old('city', $user->profile->city ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">State</label>
            <input name="state" value="{{ old('state', $user->profile->state ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Postal code</label>
            <input name="postal_code" value="{{ old('postal_code', $user->profile->postal_code ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Country</label>
            <input name="country" value="{{ old('country', $user->profile->country ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>
        </div>

        <h3 class="text-lg font-medium mb-2">Shipping Information</h3>
        <div class="form-grid mb-6">
          <div>
            <label class="block text-sm font-medium text-gray-700">Recipient name</label>
            <input name="shipping_name" value="{{ old('shipping_name', $user->profile->shipping_name ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Shipping address</label>
            <input name="shipping_address" value="{{ old('shipping_address', $user->profile->shipping_address ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">City</label>
            <input name="shipping_city" value="{{ old('shipping_city', $user->profile->shipping_city ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">State</label>
            <input name="shipping_state" value="{{ old('shipping_state', $user->profile->shipping_state ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Postal code</label>
            <input name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->profile->shipping_postal_code ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Country</label>
            <input name="shipping_country" value="{{ old('shipping_country', $user->profile->shipping_country ?? '') }}" class="mt-1 w-full px-3 py-2 border rounded" />
          </div>
        </div>

        <div class="flex justify-end">
          <button type="submit" class="px-6 py-2 bg-orange-500 text-white rounded">Save changes</button>
        </div>
      </form>
    </div>
  </div>

  <x-footer />
</body>
</html>
