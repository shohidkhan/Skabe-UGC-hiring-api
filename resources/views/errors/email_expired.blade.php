<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-red-100 to-white px-4">
  <div class="bg-white max-w-md w-full rounded-3xl shadow-xl p-8 text-center animate-fade-in">

    <div class="flex justify-center mb-6 animate-pulse">
      <div class="bg-red-100 p-4 rounded-full">
        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636L5.636 18.364M5.636 5.636L18.364 18.364" />
        </svg>
      </div>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-2">Verification Link Expired</h2>
    <p class="text-gray-600 mb-6">
      Your email verification link has expired or is invalid.
    </p>


    <div class="mt-6 text-sm text-gray-400">
      &copy; 2025 YourCompany. All rights reserved.
    </div>
  </div>
</div>

<!-- Optional Tailwind animation -->
<style>
@keyframes fade-in {
  0% { opacity: 0; transform: translateY(10px); }
  100% { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fade-in 0.6s ease-out both;
}
</style>

  </body>
</html>
