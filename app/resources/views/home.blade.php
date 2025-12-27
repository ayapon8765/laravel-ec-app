@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h1 class="mb-4">マイページ</h1>

    {{-- プロフィール --}}
    <div class="card mb-4 p-3 d-flex flex-row align-items-center gap-3">
        {{-- アバター --}}
        <div>
            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}"
                 alt="アバター"
                 class="rounded-circle"
                 style="width:80px; height:80px; object-fit:cover;">
        </div>

        {{-- ユーザー情報 --}}
        <div>
            <p class="mb-1"><strong>名前:</strong> {{ $user->name }}</p>
            <p class="mb-1"><strong>メール:</strong> {{ $user->email }}</p>
            <p class="mb-0"><strong>自己紹介:</strong><br>{!! nl2br(e($user->bio)) !!}</p>
            <div class="d-flex gap-4 mt-2">
    <div>
        <strong>{{ $user->followings()->count() }}</strong>
        <span class="text-muted">フォロー</span>
    </div>
    <div>
        <strong>{{ $user->followers()->count() }}</strong>
        <span class="text-muted">フォロワー</span>
    </div>
    <a href="{{ route('mypage.follows.index') }}"> 　フォロー一覧を見る</a>
</div>

        </div>
    </div>

    {{-- メニュー --}}
    <div class="mb-4">
        <h3>メニュー</h3>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('mypage.profile.edit') }}" class="btn btn-outline-primary">プロフィール編集</a>
            <a href="{{ route('mypage.likes') }}" class="btn btn-outline-primary">いいね一覧</a>
            <a href="{{ route('items.all') }}" class="btn btn-outline-primary">全商品を見る</a>
            <a href="{{ route('mypage.items.index') }}" class="btn btn-outline-primary">出品一覧</a>
            <a href="{{ route('mypage.purchases') }}" class="btn btn-outline-primary">購入履歴</a>
            <a href="{{ route('mypage.sales') }}" class="btn btn-outline-primary">売上履歴</a>
        </div>
    </div>

    {{-- 商品管理 --}}
    <div class="mb-4">
        <h3>商品管理</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('mypage.items.index') }}" class="btn btn-outline-success">出品一覧</a>
            <a href="{{ route('mypage.items.create') }}" class="btn btn-outline-success">商品を出品する</a>
        </div>
    </div>

    {{-- 退会 --}}
    <form method="POST"
          action="{{ route('mypage.profile.withdraw') }}"
          onsubmit="return confirm('本当に退会しますか？この操作は取り消せません');">
        @csrf
        <button type="submit" class="btn btn-danger">退会する</button>
    </form>
</div>
@endsection
