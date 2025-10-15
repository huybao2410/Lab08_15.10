@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Chỉnh sửa sản phẩm</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>Tên sản phẩm: <input type="text" name="name" value="{{ old('name', $product->name) }}"></p>
        @error('name') <small style="color:red;">{{ $message }}</small> @enderror

        <p>Giá: <input type="number" name="price" value="{{ old('price', $product->price) }}"></p>
        @error('price') <small style="color:red;">{{ $message }}</small> @enderror

        <p>Tồn kho: <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"></p>
        @error('stock') <small style="color:red;">{{ $message }}</small> @enderror

        <p>Danh mục:
            <select name="category_id">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </p>
        @error('category_id') <small style="color:red;">{{ $message }}</small> @enderror

        <button type="submit">Cập nhật</button>
        <a href="{{ route('products.index') }}">Hủy</a>
    </form>
</div>
@endsection
