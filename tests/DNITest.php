<?php

use PHPUnit\Framework\TestCase;
use App\DNI;

require_once __DIR__ . '/../vendor/autoload.php';

class DNITest extends TestCase
{
    public function testGetDNIConLetraCon12345678()
    {
        $dni = new DNI(12345678);
        $this->assertEquals("12345678Z", $dni->getDNIConLetra());
    }
}
