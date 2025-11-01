<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthAdminRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('dashboard.index')->with(['info' => 'أنت مسجل دخول بالفعل']);
        }
        return view('admin.auth.login');
    }

    // public function login(AuthAdminRequest $request)
    // {
    //     try {
    //         $credentials = $request->only('email', 'password');

    //         if (Auth::guard('admin')->attempt($credentials)) {
    //             $request->session()->regenerate();

    //             return redirect()->route('dashboard.index')->with('success', 'تم تسجيل الدخول بنجاح ✅');
    //         }
    //         return back()->with([
    //             'error' => 'بيانات الدخول غير صحيحة، حاول مرة تانية.',
    //         ]);
    //     } catch (\Throwable $e) {
    //         // لو حصل أي خطأ غير متوقع
    //         return back()->withErrors([
    //             'error' => 'حدث خطأ أثناء عملية تسجيل الدخول، حاول مرة تانية.',
    //         ]);
    //     }
    // }

    public function login(AuthAdminRequest $request)
{
    try {
        $credentials = $request->only('email', 'password');

        // نجيب بيانات الأدمن من خلال الإيميل
        $admin = \App\Models\Admin::where('email', $credentials['email'])->first();

        // لو الأدمن مش موجود
        if (!$admin) {
            return back()->with(['error' => 'البريد الإلكتروني غير مسجل لدينا.']);
        }

        // لو الأدمن غير مفعل
        if ($admin->status == 0) {
            return back()->with(['error' => 'الحساب غير مفعل، برجاء التواصل مع الإدارة.']);
        }

        // محاولة تسجيل الدخول
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard.index')->with('success', 'تم تسجيل الدخول بنجاح ✅');
        }

        // في حالة كلمة المرور غلط
        return back()->with(['error' => 'بيانات الدخول غير صحيحة، حاول مرة تانية.']);

    } catch (\Throwable $e) {
        return back()->withErrors([
            'error' => 'حدث خطأ أثناء عملية تسجيل الدخول، حاول مرة تانية.',
        ]);
    }
}



    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'تم تسجيل الخروج بنجاح ✅');
    }
}
