<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Los tests usan el disco local aunque el entorno tenga S3.
        config(['media.disk' => 'public']);
    }
}
