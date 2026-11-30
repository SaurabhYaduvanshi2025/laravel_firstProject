<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Registration</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h2>Registration Form</h2>
        <a href="{{ route('registrations.index') }}" class="btn btn-primary">View All Records</a>
    </div>

    <form action="{{ route('registrations.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}">
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Surname</label>
                <input type="text" name="surname" value="{{ old('surname') }}">
                @error('surname') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" value="{{ old('age') }}">
                @error('age') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile" value="{{ old('mobile') }}">
                @error('mobile') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="2">{{ old('address') }}</textarea>
                @error('address') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label>Comment (Optional)</label>
                <textarea name="comment" rows="2">{{ old('comment') }}</textarea>
                @error('comment') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Save Data</button>
    </form>
</div>
</body>
</html>