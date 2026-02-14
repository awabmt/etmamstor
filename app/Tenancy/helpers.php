<?php

if (! function_exists('tenancy')) {
    function tenancy(): \App\Tenancy\Tenancy
    {
        return app(\App\Tenancy\Tenancy::class);
    }
}
