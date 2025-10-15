@extends('layouts.app')

@section('content')
<h2>Danh sách người dùng và thông tin cá nhân</h2>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Email</th>
        <th>Địa chỉ</th>
        <th>SĐT</th>
    </tr>
    @foreach($users as $u)
    <tr>
        <td>{{ $u->id }}</td>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>{{ $u->profile->address ?? '-' }}</td>
        <td>{{ $u->profile->phone ?? '-' }}</td>
    </tr>
    @endforeach
</table>
@endsection
