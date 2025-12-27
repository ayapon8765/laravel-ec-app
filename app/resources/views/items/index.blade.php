@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="fw-bold mb-4">全商品一覧</h2>

    <div class="row">
        @forelse ($items as $item)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img
                        src="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/no-image.png') }}"
                        class="card-img-top"
                    >
                    <div class="card-body">
                        <h5>{{ $item->name }}</h5>
                        <p>¥{{ number_format($item->price) }}</p>
                        <a href="{{ route('items.show', $item->id) }}" class="btn btn-sm btn-outline-primary">
                            詳細
                        </a>
                        
                        <span>
    ❤️ {{ $item->likes->count() }}
</span>


                    </div>
                </div>
            </div>
        @empty
            <p>商品がありません</p>
        @endforelse
    </div>
    <form method="GET" action="{{ route('items.all') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="keyword" value="{{ $keyword ?? '' }}"
               class="form-control" placeholder="商品名・説明で検索">
    </div>

    <div class="col-md-2">
        <input type="number" name="min_price" value="{{ $min_price ?? '' }}"
               class="form-control" placeholder="最低価格" min="0">
    </div>

    <div class="col-md-2">
        <input type="number" name="max_price" value="{{ $max_price ?? '' }}"
               class="form-control" placeholder="最高価格" min="0">
    </div>

    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">検索</button>
        <a href="{{ route('items.all') }}" class="btn btn-outline-secondary w-100">クリア</a>
    </div>
</form>

    {{ $items->links() }}
</div>
@endsection
