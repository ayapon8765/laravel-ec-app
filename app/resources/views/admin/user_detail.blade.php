@extends('layouts.app')

@section('content')
<div class="container">
    <h1>ユーザー詳細</h1>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>ID：</strong> {{ $user->id }}</p>
            <p><strong>名前：</strong> {{ $user->name }}</p>
            <p><strong>Email：</strong> {{ $user->email }}</p>

            <p><strong>状態：</strong>
                @if($user->stop_flg)
                    <span class="text-danger">停止中</span>
                @else
                    <span class="text-success">利用中</span>
                @endif
            </p>

            @if(!$user->stop_flg)
                <a href="{{ route('admin.user.stop.confirm', $user->id) }}" class="btn btn-danger">
                    利用停止
                </a>
            @endif

            <a href="{{ route('admin.user.list') }}" class="btn btn-secondary">
                一覧へ戻る
            </a>
        </div>
    </div>
</div>
@endsection
