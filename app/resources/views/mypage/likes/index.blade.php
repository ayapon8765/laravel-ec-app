@extends('layouts.app')

@section('content')
<div class="container">
    <h1>いいね一覧</h1>

    @if($items->isEmpty())
        <p>いいねした商品はありません。</p>
    @else
        <div class="row">
            @foreach($items as $item)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/no-image.png') }}"
                             class="card-img-top">

                        <div class="card-body">
                            <h5>{{ $item->name }}</h5>
                            <p>¥{{ number_format($item->price) }}</p>

                            {{-- ❤️ 数だけ表示 --}}
                            <div class="like-count mb-2">
                                ❤️ {{ $item->likes->count() }}
                            </div>

                            <a href="{{ route('mypage.items.show', $item->id) }}"
                               class="btn btn-sm btn-primary">
                                詳細
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
