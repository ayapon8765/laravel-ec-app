@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="mb-4">商品編集</h2>

    <div class="card item-card mx-auto" style="max-width: 600px;">
        <div class="card-body">

            {{-- ✅ 成功メッセージ --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ✅ エラーまとめ表示 --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ✅ novalidate でブラウザ標準バリデーション（黄色い！）を無効化 --}}
            <form action="{{ route('mypage.items.update', $item->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  novalidate>
                @csrf
                @method('PUT')

                {{-- 商品名 --}}
                <div class="mb-3">
                    <label class="form-label">商品名</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $item->name) }}"
                        maxlength="50"
                        placeholder="50文字以内で入力"
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 価格 --}}
                <div class="mb-3">
                    <label class="form-label">価格</label>
                    <input
                        type="number"
                        name="price"
                        class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price', $item->price) }}"
                        min="0"
                        step="1"
                        placeholder="0以上で入力"
                    >
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 状態 --}}
                <div class="mb-3">
                    <label class="form-label">状態</label>
                    <select name="condition" class="form-select @error('condition') is-invalid @enderror">
                        <option value="0" {{ old('condition', $item->condition) == 0 ? 'selected' : '' }}>新品</option>
                        <option value="1" {{ old('condition', $item->condition) == 1 ? 'selected' : '' }}>未使用に近い</option>
                        <option value="2" {{ old('condition', $item->condition) == 2 ? 'selected' : '' }}>やや傷や汚れあり</option>
                    </select>
                    @error('condition')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 説明 --}}
                <div class="mb-3">
                    <label class="form-label">商品説明</label>
                    <textarea
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        maxlength="1000"
                        placeholder="任意（1000文字以内）"
                    >{{ old('description', $item->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 画像 --}}
                <div class="mb-3">
                    <label class="form-label">画像（変更する場合のみ）</label><br>

                    @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}" class="item-image mb-2" alt="商品画像">
                    @endif

                    <input
                        type="file"
                        name="image"
                        class="form-control @error('image') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- 更新ボタン --}}
                <button type="submit" class="btn btn-primary w-100 mb-2">更新する</button>
            </form>

            {{-- 削除ボタン --}}
            <form action="{{ route('mypage.items.destroy', $item->id) }}"
                  method="POST"
                  onsubmit="return confirm('本当に削除しますか？');">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger w-100">削除する</button>
            </form>

        </div>
    </div>
</div>

<style>
.item-card {
    border: none;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,.08);
    transition: transform .2s ease, box-shadow .2s ease;
}
.item-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,.12);
}
.item-image {
    width: 100%;
    max-height: 200px;
    object-fit: cover;
    border-radius: 8px;
}
</style>
@endsection
