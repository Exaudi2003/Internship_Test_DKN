<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Upload File TXT</title>
</head>
<body>
<h2>Upload File TXT</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="post" action="{{ route('upload.file') }}" enctype="multipart/form-data">
    @csrf
    <input type="file" name="txtfile" accept=".txt" required>
    <button type="submit">Upload</button>
</form>

<p><a href="{{ route('read') }}">Kembali ke Read</a></p>

</body>
</html>
