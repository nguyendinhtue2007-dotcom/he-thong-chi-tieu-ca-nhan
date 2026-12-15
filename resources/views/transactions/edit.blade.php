@extends('layouts.app', [
    'title' => 'Chỉnh sửa giao dịch',
    'header' => 'Chỉnh sửa giao dịch Thu / Chi',
])

@section('content')
    <div style="max-width:680px; width:100%; margin:0 auto;">
        <div class="card">
            <div class="card-header" style="padding-bottom:14px; border-bottom:1px solid var(--bg-muted);">
                <div>
                    <h2 class="card-title">Cập nhật giao dịch</h2>
                    <p class="card-subtitle">Điều chỉnh số tiền, danh mục hoặc ngày phát sinh giao dịch.</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="link-primary" style="color:var(--ink-soft);">← Quay lại</a>
            </div>

            <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="form-stack">
                @csrf
                @method('PUT')

                @include('transactions._form', ['transaction' => $transaction])

                <div class="form-footer">
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline">Hủy</a>
                    <button type="submit" class="btn btn-primary">Cập nhật giao dịch</button>
                </div>
            </form>
        </div>
    </div>
@endsection
