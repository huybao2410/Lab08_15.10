@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Thêm sản phẩm mới</h2>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <p>Tên sản phẩm: <input type="text" name="name" value="{{ old('name') }}"></p>
        @error('name') <small style="color:red;">{{ $message }}</small> @enderror

        <p>Giá: <input type="number" name="price" value="{{ old('price') }}"></p>
        @error('price') <small style="color:red;">{{ $message }}</small> @enderror

        <p>Tồn kho: <input type="number" name="stock" value="{{ old('stock') }}"></p>
        @error('stock') <small style="color:red;">{{ $message }}</small> @enderror

        <p>Danh mục:
            <select name="category_id">
                <option value="">--Chọn danh mục--</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </p>
        @error('category_id') <small style="color:red;">{{ $message }}</small> @enderror

        <button type="submit">Lưu</button>
        <a href="{{ route('products.index') }}">Hủy</a>
    </form>
</div>
@endsection
