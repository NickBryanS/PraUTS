@extends('layout')

@section('title', 'Admin - Daftar Produk')

@section('content')
    <h2>Admin - Daftar Produk</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>

    @if($products->isEmpty())
        <p style="margin-top:15px;">Belum ada produk. Silakan tambah produk baru.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:60px; height:60px; object-fit:cover; border-radius:4px;">
                            @else
                                <span style="color:#999;">-</span>
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description ?? '-' }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            @foreach($product->categories as $category)
                                <span style="background:#eee; padding:2px 6px; border-radius:3px; font-size:13px;">{{ $category->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus produk ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
