<h1 style="text-align:center;">Daftar Film</h1>

<!-- Form Tambah/Edit Film -->
<form action="{{ isset($editFilm) ? url('/films/'.$editFilm['id']) : url('/films') }}" method="POST" style="margin: 20px auto; width: 400px; padding: 15px; border:1px solid #ccc; border-radius:8px;">
    @csrf
    @if(isset($editFilm))
        @method('PUT')
    @endif
    <h3>{{ isset($editFilm) ? 'Edit Film' : 'Tambah Film' }}</h3>
    <table style="width:100%; border-spacing:8px;">
        <tr>
            <td>Nama:</td>
            <td><input type="text" name="nama" value="{{ $editFilm['nama'] ?? '' }}" style="width:100%; padding:5px;"></td>
        </tr>
        <tr>
            <td>Deskripsi:</td>
            <td><input type="text" name="deskripsi" value="{{ $editFilm['deskripsi'] ?? '' }}" style="width:100%; padding:5px;"></td>
        </tr>
        <tr>
            <td>Tanggal Rilis:</td>
            <td><input type="date" name="tanggal_rilis" value="{{ $editFilm['tanggal_rilis'] ?? '' }}" style="width:100%; padding:5px;"></td>
        </tr>
        <tr>
            <td>Rating:</td>
            <td><input type="number" name="rating" min="0" max="10" value="{{ $editFilm['rating'] ?? '' }}" style="width:100%; padding:5px;"></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center; padding-top:10px;">
                <button type="submit" style="padding:5px 15px; background-color:green; color:white; border:none; border-radius:4px; cursor:pointer;">
                    {{ isset($editFilm) ? 'Update' : 'Tambah' }}
                </button>
                @if(isset($editFilm))
                    <a href="{{ url('/films') }}" style="margin-left:10px; text-decoration:none; padding:5px 15px; background-color:gray; color:white; border-radius:4px;">Batal</a>
                @endif
            </td>
        </tr>
    </table>
</form>

<!-- Tabel Daftar Film -->
<table border="1" cellpadding="8" cellspacing="0" style="width:90%; margin:20px auto; border-collapse: collapse; text-align:center;">
    <thead style="background-color:#f2f2f2;">
        <tr>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Tanggal Rilis</th>
            <th>Rating</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($films as $film)
        <tr>
            <td>{{ $film['nama'] }}</td>
            <td>{{ $film['deskripsi'] }}</td>
            <td>{{ \Carbon\Carbon::parse($film['tanggal_rilis'])->format('d/m/Y') }}</td>
            <td>{{ $film['rating'] }}</td>
            <td>
                <a href="{{ url('/films?edit='.$film['id']) }}" style="margin-right:5px; text-decoration:none; padding:3px 8px; background-color:blue; color:white; border-radius:4px;">Edit</a>
                <form action="{{ url('/films/'.$film['id']) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding:3px 8px; background-color:red; color:white; border:none; border-radius:4px; cursor:pointer;">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
