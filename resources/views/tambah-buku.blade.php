@extends('app')

@section('content')
    <h1>Tambah Buku</h1>
    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div>
            <label>Judul</label>
            <input type="text" name="judul" required>
        </div>
        <div>
            <label>Pengarang</label>
            <input type="text" name="pengarang" required>
        </div>
        <div>
            <label>Penerbit</label>
            <input type="text" name="penerbit" required>
        </div>
        <div>
            <label>Kategori</label>
            <select name="kategori_buku_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit">Simpan</button>
        </div>
    </form>
@endsection
