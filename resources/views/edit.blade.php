<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Data</title>
</head>
<body>
<h2>Edit Data Tabungan</h2>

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
        <button type="submit">Simpan</button>
        <a href="{{ route('read') }}">Batal</a>
    </p>
</form>

</body>
</html>
