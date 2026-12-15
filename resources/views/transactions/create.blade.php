@extends('layouts.app', [
    'title' => 'Ghi nhận giao dịch mới',
    'header' => 'Ghi nhận khoản Thu / Chi mới',
])

@section('content')
    <div style="max-width:680px; width:100%; margin:0 auto;">
        <div class="card">
            <div class="card-header" style="padding-bottom:14px; border-bottom:1px solid var(--bg-muted);">
                <div>
                    <h2 class="card-title">Thông tin giao dịch</h2>
                    <p class="card-subtitle">Hệ thống tự động kiểm tra và cảnh báo nếu khoản chi vượt hạn mức ngân sách.</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="link-primary" style="color:var(--ink-soft);">← Quay lại</a>
            </div>

            <form method="POST" action="{{ route('transactions.store') }}" class="form-stack">
                @csrf

                @include('transactions._form')

                <div class="form-footer">
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline">Hủy</a>
                    <button type="submit" class="btn btn-primary">Lưu giao dịch</button>
                </div>
            </form>
        </div>
    </div>
@endsection
