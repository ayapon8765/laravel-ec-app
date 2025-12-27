@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">フォロー管理</h2>

    <div class="row">
        {{-- フォロー中 --}}
        <div class="col-md-6">
            <h4>フォロー中（{{ $followings->count() }}）</h4>

            @forelse ($followings as $follow)
                <div class="card mb-2 p-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <span>{{ $follow->name }}</span>

                        <form method="POST" action="{{ route('mypage.unfollow', $follow) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                フォロー解除
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted">フォローしているユーザーはいません</p>
            @endforelse
        </div>

        {{-- フォロワー --}}
        <div class="col-md-6">
            <h4>フォロワー（{{ $followers->count() }}）</h4>

            @forelse ($followers as $follower)
                <div class="card mb-2 p-2">
                    <span>{{ $follower->name }}</span>
                </div>
            @empty
                <p class="text-muted">フォロワーはいません</p>
            @endforelse
        </div>
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-4">
        マイページに戻る
    </a>
</div>
@endsection
