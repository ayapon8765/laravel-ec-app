@extends('layouts.app')

@section('content')
<div class="container">
    <h1>管理者：商品一覧</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>商品名</th>
                <th>価格</th>
                <th>出品者</th>
                <th>ステータス</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
        @foreach($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>¥{{ number_format($item->price) }}</td>
                <td>{{ $item->user->name ?? '退会ユーザー' }}</td>

                <td>
                    @if($item->status === 0)
                        <span class="text-success">公開</span>
                    @elseif($item->status === 1)
                        <span class="text-warning">非公開</span>
                    @else
                        <span class="text-danger">管理者非表示</span>
                    @endif
                </td>

                <td>
                    @if($item->status !== 2)
                        {{-- 公開/非公開 切替（0 ↔ 1） --}}
                        <form action="{{ route('admin.item.toggle', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-secondary">
                                公開切替
                            </button>
                        </form>

                        {{-- 管理者非表示（status=2 にする） --}}
                        <form action="{{ route('admin.item.hide', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('この商品を管理者非表示にします。よろしいですか？')">
                                非表示
                            </button>
                        </form>
                    @else
                        <span class="text-muted">操作不可</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
