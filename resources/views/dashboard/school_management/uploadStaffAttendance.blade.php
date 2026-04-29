@extends('layouts.dashboardapp')

@section('content')

<h1>Upload Attendance CSV</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

   <form action="{{ route('attendance.upload', ['client' => $client]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="csv_file" required>
    <button type="submit">Upload</button>
</form>

    @error('csv_file')
        <p style="color:red;">{{ $message }}</p>
    @enderror

@endsection
