<?php
namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\QueryException;
use Throwable;

class Handler extends ExceptionHandler
{
    // ...

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof QueryException) {
            if ($exception->errorInfo[1] == 1062) { // MySQL error code for unique constraint violation
                $errorMessage = 'Er bestaat al een account met dit e-mailadres of telefoonnummer.';
                if (strpos($exception->getMessage(), 'users_email_unique') !== false) {
                    $errorMessage = 'Er bestaat al een account met dit e-mailadres.';
                } elseif (strpos($exception->getMessage(), 'users_phonenumber_unique') !== false) {
                    $errorMessage = 'Er bestaat al een account met dit telefoonnummer.';
                }
                return response()->json([
                    'message' => $errorMessage
                ], 422);
            }
        }

        return parent::render($request, $exception);
    }
}
