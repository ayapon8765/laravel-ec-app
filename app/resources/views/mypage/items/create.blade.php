@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="mb-4">商品出品</h2>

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
    <form action="{{ route('mypage.items.store') }}"
          method="POST"
          enctype="multipart/form-data"
          novalidate>
        @csrf

        {{-- 商品名 --}}
        <div class="mb-3">
            <label class="form-label">商品名</label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   maxlength="50"
                   placeholder="50文字以内で入力">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 価格 --}}
        <div class="mb-3">
            <label class="form-label">価格</label>
            <input type="number"
                   name="price"
                   class="form-control @error('price') is-invalid @enderror"
                   value="{{ old('price') }}"
                   min="0"
                   step="1"
                   placeholder="0以上で入力">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 商品状態 --}}
        <div class="mb-3">
            <label class="form-label">商品状態</label>
            <select name="condition"
                    class="form-select @error('condition') is-invalid @enderror">
                <option value="0" {{ old('condition') === "0" ? 'selected' : '' }}>新品</option>
                <option value="1" {{ old('condition') === "1" ? 'selected' : '' }}>良い</option>
                <option value="2" {{ old('condition') === "2" ? 'selected' : '' }}>悪い</option>
            </select>
            @error('condition')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- 説明 --}}
        <div class="mb-3">
            <label class="form-label">説明</label>
            <textarea name="description"
                      class="form-control @error('description') is-invalid @enderror"
                      rows="4"
                      maxlength="1000"
                      placeholder="任意（1000文字以内）">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- 画像（出品は必須想定） --}}
        <div class="mb-3">
            <label class="form-label">画像</label>
            <input type="file"
                   name="image"
                   class="form-control @error('image') is-invalid @enderror"
                   accept="image/jpeg,image/png,image/webp">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary w-100">
            出品する
        </button>
    </form>
</div>
@endsection
