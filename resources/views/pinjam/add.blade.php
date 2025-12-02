<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Buku</title>
</head>
<body>
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <h2>Form Pinjam Buku</h2>
    <form action="{{ url('pinjam/save') }}" method="post" accept-charset="utf-8">
    @csrf
        Anggota : <select name="ID_Anggota">
            <option value="">-Pilih anggota-</option>
            @foreach ($optanggota as $key => $value)
                @if (old('ID_Anggota') == $key)
                <option value="{{ $key }}" selected>{{ $value }}</option>
                @else
                <option value="{{ $key }}">{{ $value }}</option>
                @endif
            @endforeach
        </select>
        <br/><br/>Buku : <select name="ID_Buku">
            <option value="">-Pilih buku-</option>
            @foreach ($optbuku as $key => $value)
            @if (old('ID_Buku') == $key)
            <option value="{{ $key }}" selected>{{ $value }}</option>
            @else
            <option value="{{ $key }}">{{ $value }}</option>
            @endif
            @endforeach
        </select>
        <br/><br/>Tgl.Pinjam : <input type="date" name="tgl_pinjam" value="{{ old('tgl_pinjam') }}" />
        <br/><br/>Tgl.Kembali : <input type="date" name="tgl_kembali" value="{{ old('tgl_kembali') }}" />
        <br/><br/><input type="submit" name="btn_simpan" value="simpan">
        <input type="reset" name="btn_batal" value="Batal" />
    </form>
    <br/><a href="{{ url('pinjam') }}">Kembali</a>
</body>
</html>
