@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card item-detail-card">
        <div class="row g-0">

            {{-- 商品画像 --}}
            <div class="col-md-6">
                @if ($item->image_path)
                    <img src="{{ asset('storage/' . $item->image_path) }}" class="img-fluid item-detail-image">
                @else
                    <img src="{{ asset('images/no-image.png') }}" class="img-fluid item-detail-image">
                @endif
            </div>

            {{-- 商品情報 --}}
            <div class="col-md-6 p-4">
                <h2>{{ $item->name }}</h2>

                <p class="item-detail-price">
                    ¥{{ number_format($item->price) }}
                </p>

                {{-- いいね --}}
                <div class="like-area mb-3" data-id="{{ $item->id }}">
                    @auth
                        <button type="button" class="btn-like btn btn-light btn-sm">
                            <span class="like-text">
                                {{ $item->likes->contains('user_id', auth()->id()) ? '❤️' : '🤍' }}
                            </span>
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm">
                            🤍 ログインしていいね
                        </a>
                    @endauth
                    <span class="like-count ms-2">
                        {{ $item->likes->count() }}
                    </span>
                </div>

                <hr>

                {{-- 出品者 + フォロー --}}
                <div class="d-flex align-items-center gap-3 mb-3">
                    <p class="mb-0">出品者：{{ $item->user->name }}</p>

                    @auth
                        @if(Auth::id() !== $item->user_id)
                            @if(Auth::user()->isFollowing($item->user->id))
                                <form method="POST" action="{{ route('unfollow', $item->user) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-secondary btn-sm">フォロー解除</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('follow', $item->user) }}">
                                    @csrf
                                    <button class="btn btn-outline-primary btn-sm">フォローする</button>
                                </form>
                            @endif
                        @endif
                    @endauth
                </div>

                <hr>

                {{-- 商品説明 --}}
                <h5>商品説明</h5>
                <p>{{ $item->description ?: '説明はありません。' }}</p>

                <hr>

                {{-- 操作ボタン --}}
                <div class="d-flex gap-2">
                    {{-- 自分の商品 --}}
                    @if(Auth::id() === $item->user_id)
                        <a href="{{ route('mypage.items.edit', $item->id) }}" class="btn btn-outline-primary">
                            編集
                        </a>

                        <form method="POST" action="{{ route('mypage.items.destroy', $item->id) }}"
                              onsubmit="return confirm('削除しますか？')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger">削除</button>
                        </form>

                    {{-- 他人の商品 --}}
                    @else
                        @if($item->status == 0)
                            {{-- 購入フォームページへリンク --}}
                            <a href="{{ route('mypage.purchases.create', $item->id) }}" class="btn btn-primary">
                                購入する
                            </a>
                        @else
                            <p class="text-muted">売り切れ</p>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- いいね Ajax --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    $('.btn-like').on('click', function () {
        const area = $(this).closest('.like-area');
        const itemId = area.data('id');

        $.post(
            '/mypage/items/' + itemId + '/like',
            {_token: '{{ csrf_token() }}'},
            function (res) {
                area.find('.like-text').text(res.liked ? '❤️' : '🤍');
                area.find('.like-count').text(res.count);
            }
        );
    });
});
</script>

{{-- CSS --}}
<style>
.item-detail-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,.08);
}
.item-detail-image {
    width: 100%;
    height: 420px;
    object-fit: cover;
}
.item-detail-price {
    font-size: 1.6rem;
    font-weight: bold;
    color: #2563eb;
}
.like-area {
    display: flex;
    align-items: center;
    gap: 8px;
}
.btn-like {
    border-radius: 50%;
}
</style>
@endsection
