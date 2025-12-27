@extends('layouts.app')

@section('content')
<div class="container">
    <h1>利用停止確認</h1>

    <p>ユーザー「{{ $user->name }}」を本当に利用停止にしますか？</p>

    <form method="POST" action="{{ route('admin.user.stop', $user->id) }}">
        @csrf
        <button type="submit" class="btn btn-danger">停止する</button>
        <a href="{{ route('admin.user.list') }}" class="btn btn-secondary">キャンセル</a>
    </form>
</div>
@endsection
