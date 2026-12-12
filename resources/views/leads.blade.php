<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leads Management</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; }
        .alert { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        form.add-form { display: flex; gap: 10px; margin-bottom: 25px; }
        input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 8px 14px; border: none; border-radius: 4px; cursor: pointer; color: #fff; }
        .btn-add { background: #28a745; }
        .btn-update { background: #007bff; }
        .btn-delete { background: #dc3545; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>

    <h2>Leads Management System</h2>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <!-- 1. Naya Lead Add Karne Ka Form -->
    <form class="add-form" action="{{ route('leads.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <button type="submit" class="btn-add">Add Lead</button>
    </form>

    <!-- 2. Saare Leads Ki Table (Update aur Delete ke saath) -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leads as $lead)
            <tr>
                <td>{{ $lead->id }}</td>
                <form action="{{ route('leads.update', $lead->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <td><input type="text" name="name" value="{{ $lead->name }}" required></td>
                    <td><input type="email" name="email" value="{{ $lead->email }}" required></td>
                    <td><input type="text" name="phone" value="{{ $lead->phone }}" required></td>
                    <td style="display: flex; gap: 6px;">
                        <button type="submit" class="btn-update">Update</button>
                </form>

                <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" onsubmit="return confirm('Pakka delete karna hai?')">
                    @csrf
                    @method('DELETE')
                        <button type="submit" class="btn-delete">Delete</button>
                </form>
                    </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
