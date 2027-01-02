@extends('layouts.main')

@section('content')
<div class="space-y-6 py-12 text-center">
  <h1 class="text-3xl font-bold">Welcome to MCAST Parking</h1>
  <a class="inline-block rounded px-4 py-2 bg-blue-700 text-white hover:bg-blue-800" href="{{ route('parking-zones.index') }}">View parking zones</a>
</div>
@endsection
