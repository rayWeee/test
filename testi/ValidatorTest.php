<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Validator;

class ValidatorTest extends TestCase
{
    public function testValidEmailIsAccepted(): void
    {
        $validator = new Validator();

        $this->assertTrue($validator->isValidEmail('test@example.com'));
    }

    public function testInvalidEmailIsRejected(): void
    {
        $validator = new Validator();

        $this->assertFalse($validator->isValidEmail('not-email'));
    }

    public function testEmptyValueIsRejected(): void
    {
        $validator = new Validator();

        $this->assertFalse($validator->isNotEmpty(''));
    }

    public function testOnlySpacesValueIsRejected(): void
    {
        $validator = new Validator();

        $this->assertFalse($validator->isNotEmpty('   '));
    }
}
