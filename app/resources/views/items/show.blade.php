@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card item-detail-card">
        <div class="row g-0">

            {{-- 商品画像 --}}
            <div class="col-md-6">
                @if ($item->image_path)
                    <img src="{{ asset('storage/' . $item->image_path) }}"
                         class="img-fluid item-detail-image">
                @else
                    <img src="{{ asset('images/no-image.png') }}"
                         class="img-fluid item-detail-image">
                @endif
            </div>

            {{-- 商品情報 --}}
            <div class="col-md-6 p-4">
                <h2>{{ $item->name }}</h2>

                <p class="item-detail-price">
                    ¥{{ number_format($item->price) }}
                </p>

                {{-- ❤️ いいね --}}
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

                {{-- 出品者 --}}
                <div class="mb-3">
                    <p class="mb-2">出品者：{{ $item->user->name }}</p>

                    @auth
                        @if(Auth::id() !== $item->user_id)
                            @if(Auth::user()->isFollowing($item->user->id))
                            <form method="POST" action="{{ route('mypage.unfollow', $item->user) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-secondary btn-sm">
                                        フォロー解除
                                    </button>
                                </form>
                            @else
                            <form method="POST" action="{{ route('mypage.follow', $item->user) }}">
                                    @csrf
                                    <button class="btn btn-outline-primary btn-sm">
                                        フォローする
                                    </button>
                                </form>
                            @endif
                        @endif
                    @endauth
                </div>

                <hr>

                {{-- 商品説明 --}}
                <h5>商品説明</h5>
                <p>
                    {{ $item->description ?: '説明はありません。' }}
                </p>

                <hr>

                {{-- 購入 --}}
@auth
    @if(Auth::id() !== $item->user_id)

        {{-- 販売中（公開=0）の時だけ購入フォームへ --}}
        @if((int)$item->status === 0)
            <a href="{{ route('mypage.purchases.create', $item) }}" class="btn btn-primary">
                購入する
            </a>

        {{-- 売り切れ（3） --}}
        @elseif((int)$item->status === 3)
            <p class="text-muted mb-0">売り切れ</p>

        {{-- 非公開（1）や 管理者非表示（2） --}}
        @else
            <p class="text-muted mb-0">この商品は現在購入できません</p>
        @endif

    @endif
@else
    <a href="{{ route('login') }}" class="btn btn-primary">
        ログインして購入
    </a>
@endauth


            </div>
        </div>
    </div>
</div>

{{-- Ajax いいね --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    $('.btn-like').on('click', function () {
        const area = $(this).closest('.like-area');
        const itemId = area.data('id');

        $.post(
            '/mypage/items/' + itemId + '/like',
            { _token: '{{ csrf_token() }}' },
            function (res) {
                area.find('.like-text').text(res.liked ? '❤️' : '🤍');
                area.find('.like-count').text(res.count);
            }
        );
    });
});
</script>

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
