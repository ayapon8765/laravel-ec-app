@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">マイページ</h1>

    <div class="card mb-4 profile-card">
        <div class="row g-0 align-items-center">
            {{-- アバター --}}
            <div class="col-md-3 text-center p-3">
                @if($user->avatar)
                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}"
                 alt="アバター"
                 class="rounded-circle"
                 style="width:80px; height:80px; object-fit:cover;">

                @else
                    <img src="{{ asset('images/default-avatar.png') }}" alt="デフォルトアバター" class="avatar-img">
                @endif
            </div>

            {{-- プロフィール情報 --}}
            <div class="col-md-9 p-3">
                <h3>{{ $user->name }}</h3>
                
                <p><strong>メール：</strong>{{ $user->email }}</p>
                <p><strong>自己紹介：</strong><br>{!! nl2br(e($user->bio)) !!}</p>


            </div>
        </div>
    </div>

    {{-- アクション --}}
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('mypage.profile.edit') }}" class="btn btn-primary">プロフィール編集</a>
        <a href="{{ route('home') }}" class="btn btn-secondary">マイページに戻る</a>
    </div>

    @if(Auth::check() && Auth::id() !== $user->id)
    @if(Auth::user()->isFollowing($user->id))
        <form method="POST" action="{{ route('unfollow', $user) }}">
            @csrf
            @method('DELETE')
            <button type="submit">フォロー解除</button>
        </form>
    @else
        <form method="POST" action="{{ route('follow', $user) }}">
            @csrf
            <button type="submit">フォローする</button>
        </form>
    @endif
@endif


{{-- ページ専用CSS --}}
<style>
.profile-card {
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,.08);
    overflow: hidden;
    background-color: #fff;
}

.avatar-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ccc;
}

.profile-card h3 {
    margin-bottom: 0.5rem;
}

.profile-card p {
    margin-bottom: 0.3rem;
}

.d-flex.gap-2 a {
    min-width: 150px;
}
</style>
@endsection
