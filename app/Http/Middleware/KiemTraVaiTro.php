<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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

        $vaiTroHienTai = strtolower(trim((string) auth()->user()->vai_tro));
        $vaiTroChoPhepNormalized = array_map(
            fn ($vaiTro) => strtolower(trim((string) $vaiTro)),
            $vaiTroChoPhep
        );

        Log::info('CHECK_ROLE', [
            'route' => $request->route()?->getName(),
            'path' => $request->path(),
            'user_id' => auth()->id(),
            'vai_tro_hien_tai' => $vaiTroHienTai,
            'vai_tro_cho_phep' => $vaiTroChoPhepNormalized,
        ]);

        if (!in_array($vaiTroHienTai, $vaiTroChoPhepNormalized, true)) {
            Log::warning('ROLE_FORBIDDEN', [
                'route' => $request->route()?->getName(),
                'path' => $request->path(),
                'user_id' => auth()->id(),
                'vai_tro_hien_tai' => $vaiTroHienTai,
                'vai_tro_cho_phep' => $vaiTroChoPhepNormalized,
            ]);

            abort(403, 'Bạn không có quyền truy cập chức năng này.');
        }

        return $next($request);
    }
}