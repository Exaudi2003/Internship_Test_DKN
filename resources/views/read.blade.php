<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Read & Edit Data</title>
</head>
<body>
<h2>Data Tabungan</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if (empty($headers))
    <p>File kosong atau belum tersedia.</p>
@else
<form method="post" action="{{ route('update') }}">
    @csrf
    @foreach ($headers as $header)
        <input type="hidden" name="headers[]" value="{{ $header }}">
    @endforeach
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $i => $row)
                <tr>
                    @foreach ($headers as $h)
                        <td>
                            <input type="text" name="rows[{{ $i }}][{{ $h }}]" value="{{ $row[$h] ?? '' }}">
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>
        <button type="submit">Simpan Perubahan</button>
    </p>
</form>
@endif

<p>
    <a href="{{ route('edit') }}">Edit di Halaman Terpisah</a> |
    <a href="{{ route('upload.form') }}">Upload File Baru</a>
</p>

</body>
</html>
