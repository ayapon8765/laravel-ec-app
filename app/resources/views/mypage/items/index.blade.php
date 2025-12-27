@extends('layouts.app')

@section('content')
<div class="container my-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">マイ出品一覧</h2>
        <a href="{{ route('mypage.items.create') }}" class="btn btn-primary">
            新規出品
        </a>
    </div>

    <div class="row">
        @forelse ($items as $item)
            <div class="col-md-3 mb-4">
                <div class="card h-100 item-card">

                    {{-- 商品画像 --}}
                    <img
                        src="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/no-image.png') }}"
                        class="card-img-top item-image"
                        alt="{{ $item->name }}"
                    >

                    <div class="card-body d-flex flex-column">

                        {{-- 商品名・価格 --}}
                        <h5 class="card-title mb-1">{{ $item->name }}</h5>
                        <p class="item-price mb-2">
                            ¥{{ number_format($item->price) }}
                        </p>

                        {{-- いいね --}}
                        <div class="item-like mb-3" data-id="{{ $item->id }}">
                            <button class="btn-like btn btn-light btn-sm" type="button">
                                <span class="like-text">
                                    {{ $item->likes->contains('user_id', auth()->id()) ? '❤️' : '🤍' }}
                                </span>
                            </button>
                            <span class="like-count">
                                {{ $item->likes->count() }}
                            </span>
                        </div>

                        {{-- 操作ボタン --}}
                        <div class="item-actions mt-auto">
                            <a href="{{ route('items.show', $item->id) }}"
                               class="btn btn-outline-primary btn-sm">
                                詳細
                            </a>

                            <a href="{{ route('mypage.items.edit', $item->id) }}"
                               class="btn btn-outline-secondary btn-sm">
                                編集
                            </a>

                            <form action="{{ route('mypage.items.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('本当に削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm">
                                    削除
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">出品中の商品はありません。</p>
        @endforelse
    </div>
</div>

{{-- Ajaxいいね --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    $('.btn-like').on('click', function (e) {
        e.preventDefault();

        const $area = $(this).closest('.item-like');
        const itemId = $area.data('id');

        $.ajax({
            url: '/mypage/likes/' + itemId + '/toggle',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                $area.find('.like-text').text(res.liked ? '❤️' : '🤍');
                $area.find('.like-count').text(res.count);
            }
        });
    });
});
</script>

<style>
.item-image {
    height: 180px;
    object-fit: cover;
}

.item-price {
    font-weight: bold;
    color: #2563eb;
}

/* ★ ボタン完全均等 */
.item-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
}

.item-actions .btn {
    width: 100%;
}
</style>
@endsection
