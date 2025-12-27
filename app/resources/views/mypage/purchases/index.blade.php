@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="fw-bold mb-4">購入履歴一覧</h2>

    @if($purchases->isEmpty())
        <p class="text-muted">まだ購入した商品はありません。</p>
    @else
        <div class="row g-4">
            @foreach($purchases as $purchase)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 item-card position-relative">
                        {{-- 商品画像 --}}
                        <img 
                            src="{{ $purchase->item->image_path ? asset('storage/' . $purchase->item->image_path) : asset('images/no-image.png') }}"
                            class="item-image card-img-top"
                            alt="{{ $purchase->item->name }}"
                        >

                        {{-- いいね表示（簡易） --}}
                        <div class="item-like">
                            ❤️ {{ $purchase->item->likes->count() }}
                        </div>

                        {{-- 商品情報 --}}
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $purchase->item->name }}</h5>
                            <p class="item-price mb-1">¥{{ number_format($purchase->item->price) }}</p>
                            <p class="text-muted mb-1">
                                購入日: 
                                {{ \Carbon\Carbon::parse($purchase->purchased_at)->format('Y/m/d') }}
                            </p>
                            <p class="mb-0">
                                状態: 
                                @if ($purchase->item->condition === 0)
                                    新品
                                @elseif ($purchase->item->condition === 1)
                                    良い
                                @else
                                    悪い
                                @endif
                            </p>

                            {{-- 詳細ボタン --}}
                            <a href="{{ route('mypage.purchases.show', $purchase) }}" class="btn btn-sm btn-outline-primary">
                                詳細
                            </a>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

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

.item-image {
    height: 200px;
    object-fit: cover;
    border-top-left-radius: 14px;
    border-top-right-radius: 14px;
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
}
</style>
@endsection
