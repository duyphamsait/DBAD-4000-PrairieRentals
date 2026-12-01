<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.connections.admin_demo.database' => ':memory:']);
        \Illuminate\Support\Facades\DB::purge('admin_demo');
    }
}
