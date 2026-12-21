<div>
    <h2>Dashboard (Logged In)</h2>
<p>Welcome: <b>{{ session('user') }}</b></p>
<p>Session ID: <code>{{ session()->getId() }}</code></p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

</div>
