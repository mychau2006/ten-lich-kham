<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KiemTraVaiTro
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$vaiTroChoPhep
    ): Response {
        if (!auth()->check()) {
            return redirect()->route('dang-nhap');
        }

        $vaiTroHienTai = auth()->user()->vai_tro;

        if (!in_array($vaiTroHienTai, $vaiTroChoPhep, true)) {
            abort(403, 'Bạn không có quyền truy cập chức năng này.');
        }

        return $next($request);
    }
}
