@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="fw-bold mb-4">売上履歴</h2>

    <div class="row g-4">
        @forelse ($sales as $sale)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card item-card h-100">

                {{-- 商品画像 --}}
                <img 
                    src="{{ $sale->item->image_path ? asset('storage/' . $sale->item->image_path) : asset('images/no-image.png') }}" 
                    alt="{{ $sale->item->name }}" 
                    class="item-image"
                >

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $sale->item->name }}</h5>
                    <p class="item-price mb-1">¥{{ number_format($sale->price) }}</p>

                    {{-- 購入者 --}}
                    <p class="mb-1"><small>購入者: {{ $sale->user->name }}</small></p>
                    <p class="mb-1"><small>購入日時: {{ $sale->purchased_at->format('Y-m-d H:i') }}</small></p>
                    
                    <a href="{{ route('mypage.purchases.show', ['purchase' => $sale->id, 'from' => 'sales']) }}"
                    class="btn btn-sm btn-outline-primary">
                    詳細
                    </a>


                </div>
            </div>
        </div>
        @empty
        <p>売上履歴はありません。</p>
        @endforelse
    </div>
    <div class="alert alert-info fw-bold">
    売上合計：¥{{ number_format($totalSales) }}
</div>


    {{-- ページネーション --}}
    <div class="mt-4">
        {{ $sales->links() }}
    </div>
</div>

{{-- CSS（購入履歴ページと同じデザイン） --}}
<style>
.item-card {
    border: none;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 6px 18px rgba(0,0,0,.08);
    transition: transform .2s ease, box-shadow .2s ease;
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
.card-title {
    font-size: 1rem;
    font-weight: 600;
}
.item-price {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2563eb;
}
</style>
@endsection
