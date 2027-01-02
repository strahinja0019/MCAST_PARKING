<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MCAST Parking</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="min-h-screen bg-gray-100 text-gray-800">
    <nav class="border-b bg-white">
      <div class="mx-auto flex max-w-5xl items-center gap-6 px-4 py-4">
        <a class="text-lg uppercase" href="{{ url('/') }}"><strong>MCAST Parking</strong></a>
        <a class="text-gray-600 hover:text-gray-900" href="{{ route('parking-zones.index') }}">Zones</a>
        <a class="text-gray-600 hover:text-gray-900" href="{{ route('drivers.index') }}">Drivers</a>
        <a class="text-gray-600 hover:text-gray-900" href="{{ route('reservations.index') }}">Reservations</a>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-4 py-8">
      @yield('content')
    </main>
    <script src="{{ asset('js/app.js') }}"></script>
  </body>
</html>
