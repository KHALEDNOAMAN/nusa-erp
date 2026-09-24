<?php

namespace App\Core\Abstracts;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller;

abstract class BaseController extends Controller
{
    use AuthorizesRequests;
    use ValidatesRequests;

    /**
     * Return a success JSON response.
     */
    protected function successResponse(mixed $data = null, string $message = 'Berhasil', int $status = 200): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    /**
     * Return an error JSON response.
     */
    protected function errorResponse(string $message = 'Terjadi kesalahan', int $status = 400, mixed $errors = null): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }

    /**
     * Flash a success message and redirect.
     */
    protected function redirectWithSuccess(string $route, string $message = 'Data berhasil disimpan'): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route($route)->with('success', $message);
    }

    /**
     * Flash an error message and redirect back.
     */
    protected function redirectWithError(string $message = 'Terjadi kesalahan'): \Illuminate\Http\RedirectResponse
    {
        return redirect()->back()->with('error', $message);
    }
}
