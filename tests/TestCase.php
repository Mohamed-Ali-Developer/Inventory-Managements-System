<?php

namespace Tests;

use Illuminate\Foundation\Testing\Attributes\Seed;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

#[Seed]
abstract class TestCase extends BaseTestCase
{
    //
    use RefreshDatabase ;
}
