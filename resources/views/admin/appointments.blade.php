@extends('layouts.app')

@section('content')
<div class="container py-5 text-white">
    <h2 class="mb-4">📋 All Booked Appointments</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-dark table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $index => $app)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $app->name }}</td>
                    <td>{{ $app->email }}</td>
                    <td>{{ $app->phone }}</td>
                    <td>{{ $app->service }}</td>
                    <td>{{ $app->date }}</td>
                    <td>{{ $app->time }}</td>
                    <td>{{ $app->message }}</td>
                    <td>
                        <form action="{{ route('appointment.delete', $app->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this appointment?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center">No Appointments Found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
