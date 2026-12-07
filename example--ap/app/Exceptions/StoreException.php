<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

/**
 * Induk (parent) semua exception domain toko -> hierarki pewarisan.
 * Laravel otomatis memanggil render() saat exception ini dilempar.
 */
abstract class StoreException extends RuntimeException
{
    abstract public function statusCode(): int;

    /** Data spesifik yang dibawa oleh exception. */
    abstract public function context(): array;

    public function render(): JsonResponse
    {
        return response()->json([
            'error'   => class_basename($this),
            'message' => $this->getMessage(),
            'data'    => $this->context(),
        ], $this->statusCode());
    }
}
