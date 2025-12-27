@extends('layouts.app')

@section('content')
<div class="container">
    <h1>管理者：ユーザー一覧</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>名前</th>
                <th>Email</th>
                <th>状態</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td><a href="{{ route('admin.user.detail', $user->id) }}">{{ $user->name }}</a></td>
                <td>{{ $user->email }}</td>
                <td>
                    @if($user->stop_flg == 0)
                        <span class="text-success">利用中</span>
                    @else
                        <span class="text-danger">停止中</span>
                    @endif
                </td>
                <td>
                    @if($user->stop_flg == 0)
                        <a href="{{ route('admin.user.stop.confirm', $user->id) }}" class="btn btn-danger btn-sm">利用停止</a>
                    @else
                        <form action="{{ route('admin.user.resume', $user->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="btn btn-success btn-sm">利用再開</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
