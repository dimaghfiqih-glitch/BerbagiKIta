<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        app()->detectEnvironment(fn () => 'testing');

        config([
            'app.env' => 'testing',
            'session.driver' => 'array',
            'cache.default' => 'array',
            'mail.default' => 'array',
            'queue.default' => 'sync',
        ]);
    }
}
