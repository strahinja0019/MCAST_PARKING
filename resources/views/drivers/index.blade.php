@extends('layouts.main')

@section('content')
<div class="mb-4 flex items-center justify-between">
  <h1 class="text-2xl font-semibold">Drivers</h1>
  <a href="{{ route('drivers.create') }}" class="rounded bg-blue-700 px-4 py-2 text-white">Add Driver</a>
</div>

<table class="w-full rounded border bg-white text-left [&_tr]:border-b [&_th]:p-3 [&_td]:p-3">
  <tr>
    <th>Name</th>
    <th>Phone</th>
    <th>Plate</th>
    <th>Actions</th>
  </tr>
  @foreach ($drivers as $driver)
  <tr>
    <td>{{ $driver->name }}</td>
    <td>{{ $driver->phone }}</td>
    <td>{{ $driver->plate_number }}</td>
    <td>
      <a href="{{ route('drivers.edit', $driver->id) }}" class="mr-3 text-blue-700">Edit</a>
      <a href="{{ route('drivers.destroy', $driver->id) }}" class="text-red-600 hover:underline to-delete">Delete</a>

      <form id="form-delete" method="POST" style="display: none">
        @csrf
        @method('DELETE')
      </form>

    </td>
  </tr>
  @endforeach
</table>

@endsection