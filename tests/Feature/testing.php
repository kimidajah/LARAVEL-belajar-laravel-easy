<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class testing extends TestCase
{
    public function testInstagram()
    {
        $instagram = env('INSTAGRAM');

        self::assertEquals("hilmnnur", $instagram);
    }
}
