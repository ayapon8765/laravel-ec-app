@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="fw-bold mb-4">全商品一覧</h2>

    {{-- 検索フォーム --}}
    <form method="GET" action="{{ route('items.all') }}" class="mb-4 d-flex">
        <input type="text" name="keyword" value="{{ $keyword ?? '' }}" class="form-control me-2" placeholder="商品名・説明で検索">
        <button type="submit" class="btn btn-primary">検索</button>
    </form>

    <div class="row g-4">
        @forelse ($items as $item)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card item-card h-100 position-relative">
                
                {{-- 商品画像 --}}
                <div class="item-image-wrapper">
                    <img 
                        src="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/no-image.png') }}"
                        alt="{{ $item->name }}"
                        class="item-image"
                    >
                </div>

                {{-- カード本文 --}}
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mb-1">{{ $item->name }}</h5>
                    <p class="item-price mb-2">¥{{ number_format($item->price) }}</p>

                    {{-- いいね --}}
                    <div class="item-like mt-auto" data-id="{{ $item->id }}">
                        <button class="btn-like btn btn-light btn-sm" type="button">
                            <span class="like-text">
                                {{ $item->likes->contains('user_id', auth()->id()) ? '❤️' : '🤍' }}
                            </span>
                        </button>
                        <span class="like-count ms-1">{{ $item->likes->count() }}</span>
                    </div>

                    {{-- 詳細ボタン --}}
                    <a href="{{ route('mypage.items.show', $item->id) }}" class="btn btn-outline-primary btn-sm mt-2">
                        詳細
                    </a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">出品中の商品はありません。</p>
        @endforelse
    </div>

    {{-- ページネーション --}}
    <div class="mt-4">
        {{ $items->links() }}
    </div>
</div>

{{-- いいね Ajax --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    $('.btn-like').on('click', function () {
        const $area = $(this).closest('.item-like');
        const itemId = $area.data('id');

        $.ajax({
            url: '/mypage/likes/' + itemId + '/toggle',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                $area.find('.like-text').text(res.liked ? '❤️' : '🤍');
                $area.find('.like-count').text(res.count);
            },
            error: function() {
                alert('通信エラーが発生しました');
            }
        });
    });
});
</script>

{{-- ページ専用CSS --}}
<style>
.item-card {
    border: none;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 6px 18px rgba(0,0,0,.08);
    transition: transform .2s ease, box-shadow .2s ease;
    position: relative;
}

.item-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 32px rgba(0,0,0,.15);
}

.item-image-wrapper {
    width: 100%;
    height: 200px;
    overflow: hidden;
    border-top-left-radius: 14px;
    border-top-right-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fafafa;
}

.item-image-wrapper img.item-image {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
}

.card-title {
    font-size: 1rem;
    font-weight: 600;
}

.item-price {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2563eb;
}

.item-like {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(255,255,255,.9);
    border-radius: 20px;
    padding: 4px 8px;
    display: flex;
    align-items: center;
    gap: 4px;
}
</style>
@endsection
