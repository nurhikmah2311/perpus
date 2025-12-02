<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pinjam</title>
</head>
<body>
    @if (session('success'))
        <div>{{ session('success') }}</div>
    @endif
    <a href="{{ url('pinjam/add') }}">Tambah Pinjam</a><br/><br/>
    <table border="1">
        <tr>
            <th>No</th>
            <th>ID Anggota</th>
            <th>ID Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
        </tr>
        @php
            $no = 0;
        @endphp
        @foreach ($query as $row)
            @php
                $no++;
            @endphp
            <tr>
                <td>{{ $no }}</td>
                <td>{{ $optanggota[$row['ID_Anggota']] ?? 'Unknown' }}</td>
                <td>{{ $optbuku[$row['ID_Buku']] ?? 'Unknown' }}</td>
                <td>{{ $row['tgl_pinjam'] }}</td>
                <td>{{ $row['tgl_kembali'] }}</td>
            </tr>
        @endforeach
    </table>
    <p>{{ $query->links('vendor.pagination.mypage') }}</p>
</body>
</html>
