<?php
use Illuminate\Auth\AuthenticationException;

class Handler extends \Exception
{
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated'
        ], 401);
    }
}