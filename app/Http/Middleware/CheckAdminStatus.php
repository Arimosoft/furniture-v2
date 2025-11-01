<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminStatus
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        // لو الأدمن موجود بس تم تعطيله
        if ($admin && $admin->status == 0) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('error', 'تم تعطيل حسابك مؤقتًا ❌');
        }

        // لو الأدمن اتحذف من الجدول
        if (!$admin) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('error', 'حدث خطأ في الحساب، برجاء تسجيل الدخول مرة أخرى ❌');
        }

        return $next($request);
    }
}
