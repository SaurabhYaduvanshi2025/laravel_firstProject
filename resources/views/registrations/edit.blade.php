<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Registration</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h2>Edit Registration</h2>
        <a href="{{ route('registrations.index') }}" class="btn btn-primary">Back to List</a>
    </div>

    <form action="{{ route('registrations.update', $registration->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $registration->name) }}">
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Surname</label>
                <input type="text" name="surname" value="{{ old('surname', $registration->surname) }}">
                @error('surname') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" value="{{ old('age', $registration->age) }}">
                @error('age') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $registration->email) }}">
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="Male" {{ old('gender', $registration->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $registration->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender', $registration->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile" value="{{ old('mobile', $registration->mobile) }}">
                @error('mobile') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="2">{{ old('address', $registration->address) }}</textarea>
                @error('address') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Comment (Optional)</label>
                <textarea name="comment" rows="2">{{ old('comment', $registration->comment) }}</textarea>
                @error('comment') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Data</button>
    </form>
</div>
</body>
</html>