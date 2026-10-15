<?php

namespace Tests\Support;

use App\Http\Middleware\VerifyCsrfToken;

// Laravel normally bypasses CSRF during tests. Exercise the real verification.
class EnforceCsrfToken extends VerifyCsrfToken
{
    protected function runningUnitTests()
    {
        return false;
    }
}
