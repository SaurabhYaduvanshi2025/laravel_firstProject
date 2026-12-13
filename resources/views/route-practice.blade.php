<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Match vs Any Route Practice</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; line-height: 1.6; }
        .box { border: 1px solid #ccc; padding: 20px; margin-bottom: 25px; border-radius: 8px; }
        button, a.btn { padding: 8px 14px; margin: 5px 5px 5px 0; cursor: pointer; text-decoration: none; display: inline-block; border: none; border-radius: 4px; color: #fff; }
        .get { background: #28a745; }
        .post { background: #007bff; }
        .put { background: #fd7e14; }
        .delete { background: #dc3545; }
    </style>
</head>
<body>

    <h2>Practice: Route::match() vs Route::any()</h2>

    <!-- PART 1: Route::match(['get', 'post']) Test -->
    <div class="box">
        <h3>1. Test Route::match(['get', 'post'])</h3>
        <p>Isme sirf <b>GET</b> aur <b>POST</b> allowed hain. DELETE dabane par error aayega:</p>

        <!-- GET Request -->
        <a href="{{ route('test.match') }}" class="btn get">Send GET</a>

        <!-- POST Request -->
        <form action="{{ route('test.match') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="post">Send POST</button>
        </form>

        <!-- DELETE Request  -->
        <form action="{{ route('test.match') }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="delete">Send DELETE (Block Hoga)</button>
        </form>
    </div>

    <!-- PART 2: Route::any() Test -->
    <div class="box">
        <h3>2. Test Route::any()</h3>
        <p>Isme <b>SAARE</b> methods (GET, POST, PUT, DELETE) chalenge:</p>

        <!-- GET Request -->
        <a href="{{ route('test.any') }}" class="btn get">Send GET</a>

        <!-- POST Request -->
        <form action="{{ route('test.any') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="post">Send POST</button>
        </form>

        <!-- PUT Request -->
        <form action="{{ route('test.any') }}" method="POST" style="display:inline;">
            @csrf
            @method('PUT')
            <button type="submit" class="put">Send PUT</button>
        </form>

        <!-- DELETE Request -->
        <form action="{{ route('test.any') }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="delete">Send DELETE</button>
        </form>
    </div>

</body>
</html>
