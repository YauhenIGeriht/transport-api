<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidUuidException;
use App\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class UuidTest extends TestCase
{
    public function testValidUuidCreation(): void
    {
        $value = '550e8400-e29b-41d4-a716-446655440000';
        $uuid = new Uuid($value);

        $this->assertEquals($value, $uuid->getValue());
        $this->assertEquals($value, (string) $uuid);
    }

    public function testUuidGeneration(): void
    {
        $uuid = Uuid::generate();

        $this->assertNotEmpty($uuid->getValue());
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            $uuid->getValue()
        );
    }

    public function testInvalidUuidThrowsException(): void
    {
        $this->expectException(InvalidUuidException::class);
        $this->expectExceptionMessage('Invalid UUID: invalid-uuid');

        new Uuid('invalid-uuid');
    }

    public function testUuidEquals(): void
    {
        $value = '550e8400-e29b-41d4-a716-446655440000';
        $uuid1 = new Uuid($value);
        $uuid2 = new Uuid($value);
        $uuid3 = new Uuid('650e8400-e29b-41d4-a716-446655440000');

        $this->assertTrue($uuid1->equals($uuid2));
        $this->assertFalse($uuid1->equals($uuid3));
    }

    /**
     * @dataProvider invalidUuidProvider
     */
    public function testInvalidUuidFormats(string $invalidUuid): void
    {
        $this->expectException(InvalidUuidException::class);

        new Uuid($invalidUuid);
    }

    public function invalidUuidProvider(): array
    {
        return [
            'empty string' => [''],
            'too short' => ['550e8400'],
            'wrong version' => ['550e8400-e29b-41d4-3716-446655440000'], // version 3, not 4
            'invalid characters' => ['550e8400-e29b-41d4-a716-44665544000g'],
            'missing dashes' => ['550e8400e29b41d4a716446655440000'],
        ];
    }
}
