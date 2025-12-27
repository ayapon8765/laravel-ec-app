@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    アカウント利用停止中
                </div>

                <div class="card-body">
                    <p class="text-center" style="font-size: 1.1em;">
                        現在、あなたのアカウントは<strong>利用停止</strong>となっています。
                    </p>

                    <p class="text-center text-muted">
                        ご不明な点がある場合は、運営までお問い合わせください。
                    </p>

                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="btn btn-secondary">
                            ログイン画面へ戻る
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
