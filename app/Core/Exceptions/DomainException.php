<?php

namespace App\Core\Exceptions;

use RuntimeException;

/**
 * Dilempar service domain bila prasyat bisnis tidak terpenuhi
 * (mis. paket tidak aktif, dokumen final tidak bisa diedit).
 * Controller mengubahnya menjadi 422 dengan pesan bahasa Indonesia.
 */
class DomainException extends RuntimeException
{
    public static function because(string $message): self
    {
        return new self($message);
    }
}
