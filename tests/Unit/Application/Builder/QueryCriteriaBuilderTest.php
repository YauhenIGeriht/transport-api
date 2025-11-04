<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Builder;

use App\Application\Builder\QueryCriteriaBuilder;
use PHPUnit\Framework\TestCase;

final class QueryCriteriaBuilderTest extends TestCase
{
    public function testBuilderCreatesDefaultCriteria(): void
    {
        $builder = QueryCriteriaBuilder::create();

        $this->assertEquals(1, $builder->currentPage);
        $this->assertEquals(20, $builder->itemsPerPage);
        $this->assertEquals(0, $builder->offset);
        $this->assertNull($builder->status);
        $this->assertNull($builder->type);
    }

    public function testBuilderFluentInterface(): void
    {
        $builder = QueryCriteriaBuilder::create()
            ->withStatus('works')
            ->withType('truck')
            ->withPage(2)
            ->withLimit(50)
            ->orderBy('created_at', 'ASC');

        $this->assertEquals('works', $builder->status);
        $this->assertEquals('truck', $builder->type);
        $this->assertEquals(2, $builder->currentPage);
        $this->assertEquals(50, $builder->itemsPerPage);
        $this->assertEquals(50, $builder->offset);
        $this->assertEquals(['created_at' => 'ASC'], $builder->ordering);
    }

    public function testBuilderEnforcesLimits(): void
    {
        $builder = QueryCriteriaBuilder::create()
            ->withPage(0)
            ->withLimit(200);

        $this->assertEquals(1, $builder->currentPage);
        $this->assertEquals(100, $builder->itemsPerPage);
    }

    public function testBuilderCalculatesOffsetCorrectly(): void
    {
        $builder = QueryCriteriaBuilder::create()
            ->withPage(3)
            ->withLimit(25);

        $this->assertEquals(50, $builder->offset);
    }

    public function testPropertyHooksWork(): void
    {
        $builder = QueryCriteriaBuilder::create()
            ->withPage(5)
            ->withLimit(10);

        $this->assertEquals(5, $builder->currentPage);
        $this->assertEquals(10, $builder->itemsPerPage);
        $this->assertEquals(40, $builder->offset);
        
        $actualOffset = ($builder->currentPage - 1) * $builder->itemsPerPage;
        $this->assertEquals($actualOffset, $builder->offset);
    }
}
