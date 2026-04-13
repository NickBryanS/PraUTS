@extends('layout')

@section('title', 'Tambah Produk')

@section('content')
    <h2>Tambah Produk Baru</h2>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Produk:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Deskripsi:</label>
        <textarea name="description" rows="3">{{ old('description') }}</textarea>

        <label>Harga:</label>
        <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required>

        <label>Gambar Produk:</label>
        <input type="file" name="image" accept="image/*">

        <label>Kategori (pilih satu atau lebih):</label>
        <select name="categories[]" multiple style="height:120px;">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <small>Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih lebih dari satu.</small>

        <br><br>
        <button type="submit" class="btn btn-success">Simpan Produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-danger">Batal</a>
    </form>
@endsection
