@extends('layout')

@section('title', 'Home - E-Commerce')

@section('content')
    <h2>Daftar Produk</h2>

    @if($products->isEmpty())
        <p>Belum ada produk tersedia.</p>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; margin-top: 15px;">
            @foreach($products as $product)
                <div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 200px; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 200px; background: #ddd; display: flex; align-items: center; justify-content: center; color: #888;">
                            Tidak ada gambar
                        </div>
                    @endif
                    <div style="padding: 15px;">
                        <h3 style="margin: 0 0 8px 0;">{{ $product->name }}</h3>
                        <p style="color: #666; font-size: 14px; margin: 0 0 8px 0;">{{ $product->description ?? '-' }}</p>
                        <p style="font-weight: bold; color: #28a745; font-size: 18px; margin: 0 0 8px 0;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <div style="margin-bottom: 10px;">
                            @foreach($product->categories as $category)
                                <span style="background:#eee; padding:2px 8px; border-radius:12px; font-size:12px;">{{ $category->name }}</span>
                            @endforeach
                        </div>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success" style="width: 100%;">+ Keranjang</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
