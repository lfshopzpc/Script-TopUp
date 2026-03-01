<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <title>{{ setting('site_title') }} - Maintenance</title>
   <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
   <div class="text-center max-w-md space-y-4">
      <img src="{{ asset('storage/' . setting('site_logo')) }}" class="h-16 mx-auto" alt="{{ setting('site_title', 'Default Title') }}">
      <h1 class="text-2xl font-semibold">Website Sedang Maintenance</h1>
      <p class="text-gray-600">Kami sedang melakukan perbaikan. Silakan kembali nanti.
      </p>
   </div>
</body>
</html>