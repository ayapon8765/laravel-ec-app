@extends('layouts.app')

@section('content')
<div class="container my-4">
    @php
        $from = request('from'); // 'sales' なら売上から来た
        $paymentLabels = [
            'card' => 'クレジットカード',
            'cash' => '現金',
            'bank' => '銀行振込',
        ];
    @endphp

    <h2 class="fw-bold mb-3">
        {{ $from === 'sales' ? '売上履歴 詳細' : '購入履歴 詳細' }}
    </h2>

    <div class="card p-3">
        <p class="mb-1"><strong>購入日時：</strong>{{ $purchase->purchased_at }}</p>

        @if($purchase->item)
            <p class="mb-1"><strong>商品名：</strong>{{ $purchase->item->name }}</p>
            <p class="mb-1"><strong>単価：</strong>¥{{ number_format($purchase->item->price) }}</p>
        @else
            <p class="mb-1 text-danger"><strong>商品：</strong>商品情報が見つかりません（削除された可能性）</p>
        @endif

        {{-- 売上側から見てる時だけ購入者を出す（任意） --}}
        @if($from === 'sales')
            <p class="mb-1"><strong>購入者：</strong>{{ $purchase->user->name ?? '不明' }}</p>
        @endif

        <p class="mb-1">
            <strong>支払い方法：</strong>
            {{ $paymentLabels[$purchase->payment_method] ?? $purchase->payment_method }}
        </p>

        <p class="mb-1"><strong>住所：</strong>{{ $purchase->address }}</p>
        <p class="mb-0"><strong>メモ：</strong>{{ $purchase->note ?: 'なし' }}</p>
    </div>

    <div class="mt-3">
        <a href="{{ $from === 'sales' ? route('mypage.sales') : route('mypage.purchases') }}"
           class="btn btn-secondary">
            一覧へ戻る
        </a>
    </div>
</div>
@endsection
