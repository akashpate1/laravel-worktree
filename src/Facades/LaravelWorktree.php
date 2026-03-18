<?php

namespace AkashPate1\LaravelWorktree\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \AkashPate1\LaravelWorktree\LaravelWorktree
 */
class LaravelWorktree extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \AkashPate1\LaravelWorktree\LaravelWorktree::class;
    }
}
