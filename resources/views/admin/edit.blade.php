@extends('layout')

@section('title', 'Edit Produk')

@section('content')
    <h2>Edit Produk: {{ $product->name }}</h2>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Produk:</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>

        <label>Deskripsi:</label>
        <textarea name="description" rows="3">{{ old('description', $product->description) }}</textarea>

        <label>Harga:</label>
        <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>

        <label>Gambar Produk:</label>
        @if($product->image)
            <div style="margin-bottom:10px;">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-width:200px; border-radius:4px;">
            </div>
        @endif
        <input type="file" name="image" accept="image/*">
        <small>Kosongkan jika tidak ingin mengganti gambar.</small>

        <label>Kategori (pilih satu atau lebih):</label>
        <select name="categories[]" multiple style="height:120px;">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @if($product->categories->contains($category->id)) selected @endif>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <small>Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih lebih dari satu.</small>

        <br><br>
        <button type="submit" class="btn btn-success">Update Produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-danger">Batal</a>
    </form>
@endsection
