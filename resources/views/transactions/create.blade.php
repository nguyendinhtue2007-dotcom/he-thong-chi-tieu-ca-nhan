@extends('layouts.app', [
    'title' => 'Ghi nhận giao dịch mới',
    'header' => 'Ghi nhận khoản Thu / Chi mới',
])

@section('content')
    <div class="max-w-2xl mx-auto w-full">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
            <div class="mb-6 pb-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Thông tin giao dịch</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Hệ thống tự động kiểm tra và cảnh báo nếu khoản chi vượt hạn mức ngân sách.</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    ← Quay lại
                </a>
            </div>

            <form method="POST" action="{{ route('transactions.store') }}" class="flex flex-col gap-6">
                @csrf

                @include('transactions._form')

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a
                        href="{{ route('transactions.index') }}"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                    >
                        Hủy
                    </a>
                    <button
                        type="submit"
                        class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition cursor-pointer"
                    >
                        Lưu giao dịch
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
