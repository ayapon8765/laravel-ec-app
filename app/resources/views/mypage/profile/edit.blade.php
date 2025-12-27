@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h1>プロフィール編集</h1>

    <div class="mb-3">
    <a href="{{ route('home') }}" class="btn btn-secondary">
        マイページに戻る
    </a>
</div>


    <form action="{{ route('mypage.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        {{-- 名前 --}}
        <div class="mb-3">
            <label class="form-label">名前</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        {{-- メール --}}
        <div class="mb-3">
            <label class="form-label">メール</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        {{-- 自己紹介 --}}
        <div class="mb-3">
            <label class="form-label">自己紹介</label>
            <textarea name="bio" class="form-control" rows="4">{{ old('bio', $user->bio) }}</textarea>
        </div>

        {{-- アバター --}}
        <div class="mb-3">
            <label class="form-label">プロフィール写真（変更する場合のみ選択）</label><br>
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle mb-2" style="width:80px; height:80px; object-fit:cover;">
            @endif
            <input type="file" name="avatar" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">更新する</button>
    </form>
</div>
@endsection
