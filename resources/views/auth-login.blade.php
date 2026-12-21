<div>
    <h2>Industry Level Login</h2>
@if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif
@if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif

<form action="{{ route('login.post') }}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="Email daalein (e.g. test@gmail.com)" required>
    <button type="submit">Login</button>
</form>

</div>
