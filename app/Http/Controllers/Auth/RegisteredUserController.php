<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\DefaultCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request, DefaultCategoryService $defaultCategoryService): RedirectResponse
    {
        $validated = $request->safe()->only(['name', 'email', 'password']);

        $user = User::create($validated);

        $defaultCategoryService->seedForUser($user);

        Auth::login($user);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Chào mừng bạn! Hệ thống đã khởi tạo sẵn bộ danh mục thu chi mặc định.');
    }
}
