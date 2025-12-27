@extends('layouts.app')

@section('content')
<div class="container">
    <h1>管理者ダッシュボード</h1>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>ユーザー数</h5>
                    <p class="fs-3">{{ $userCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>停止中ユーザー</h5>
                    <p class="fs-3 text-danger">{{ $stoppedUserCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>商品数</h5>
                    <p class="fs-3">{{ $itemCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>非表示商品</h5>
                    <p class="fs-3 text-warning">{{ $hiddenItemCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.user.list') }}" class="btn btn-primary">
            ユーザー管理
        </a>

        <a href="{{ route('admin.item.list') }}" class="btn btn-secondary">
            商品管理
        </a>
    </div>
</div>
@endsection
