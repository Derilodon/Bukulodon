<?php

namespace App\Exceptions;

use RuntimeException;

class OpenLibraryException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode = 502,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public static function connectionFailed(?\Throwable $previous = null): self
    {
        return new self(
            'Tidak dapat terhubung ke Open Library saat ini. Periksa koneksi internet dan coba lagi.',
            503,
            $previous,
        );
    }

    public static function rateLimited(): self
    {
        return new self(
            'Permintaan ke Open Library sedang dibatasi sementara. Tunggu beberapa saat lalu coba kembali.',
            429,
        );
    }

    public static function unexpectedStatus(int $status): self
    {
        return new self(
            "Open Library mengembalikan respons yang tidak diharapkan (HTTP {$status}).",
            $status >= 400 && $status < 600 ? $status : 502,
        );
    }

    public static function notFound(): self
    {
        return new self('Buku tidak ditemukan di katalog Open Library.', 404);
    }
}
