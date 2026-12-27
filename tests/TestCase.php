<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Los tests usan discos locales simulados; nunca deben tocar AWS/S3
        // ni el servicio de metadatos de infraestructura.
        config(['media.disk' => 'public']);
        Storage::fake('s3');
    }
}
