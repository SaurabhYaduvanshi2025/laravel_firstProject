<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Registrations</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h2>Saved Registrations</h2>
        <a href="{{ route('registrations.create') }}" class="btn btn-primary">+ Add New</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Age</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Comment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }} {{ $item->surname }}</td>
                    <td>{{ $item->age }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->gender }}</td>
                    <td>{{ $item->mobile }}</td>
                    <td>{{ $item->address }}</td>
                    <td>{{ $item->comment ?? '-' }}</td>
                    <td class="actions">
                        <a href="{{ route('registrations.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('registrations.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>