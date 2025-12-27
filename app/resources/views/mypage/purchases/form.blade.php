@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="fw-bold mb-4">商品購入</h2>

    {{-- バリデーションエラー全体表示 --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mypage.purchases.store', $item) }}" method="POST">
        @csrf

        {{-- 商品名 --}}
        <div class="mb-3">
            <label class="form-label">商品名</label>
            <input type="text" class="form-control" value="{{ $item->name }}" disabled>
        </div>

        {{-- 単価 --}}
        <div class="mb-3">
            <label class="form-label">単価</label>
            <input type="text" class="form-control" value="¥{{ number_format($item->price) }}" disabled>
        </div>

        {{-- 購入個数 --}}
        <div class="mb-3">
            <label class="form-label">購入個数</label>
            <input
                type="number"
                name="quantity"
                class="form-control @error('quantity') is-invalid @enderror"
                value="{{ old('quantity', 1) }}"
                min="1"
                max="99"
                required
            >
            @error('quantity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 支払い方法 --}}
        <div class="mb-3">
            <label class="form-label">支払い方法</label>
            <select
                name="payment_method"
                class="form-select @error('payment_method') is-invalid @enderror"
                required
            >
                <option value="">選択してください</option>
                <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>クレジットカード</option>
                <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>現金</option>
                <option value="bank" {{ old('payment_method') === 'bank' ? 'selected' : '' }}>銀行振込</option>
            </select>
            @error('payment_method')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 配送先住所 --}}
        <div class="mb-3">
            <label class="form-label">配送先住所</label>
            <input
                type="text"
                name="address"
                class="form-control @error('address') is-invalid @enderror"
                value="{{ old('address') }}"
                required
            >
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- メモ（任意） --}}
        <div class="mb-3">
            <label class="form-label">メモ（任意）</label>
            <textarea
                name="note"
                class="form-control @error('note') is-invalid @enderror"
                rows="3"
            >{{ old('note') }}</textarea>
            @error('note')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- ボタン --}}
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary" onclick="return confirmPurchase();">
        購入する
    </button>

    <a href="{{ url()->previous() }}" class="btn btn-secondary">
        戻る
    </a>
</div>

</form>
</div>

<script>
function confirmPurchase() {
    return confirm('この商品を購入しますか？');
}
</script>
@endsection

