<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Helpers\CaseInsensitiveSearch;
use App\Models\Project;
use InvalidArgumentException;
use Tests\TestCase;

class CaseInsensitiveSearchTest extends TestCase
{
    public function test_escape_like_normalizes_case_trims_and_escapes_wildcards(): void
    {
        $this->assertSame('proyek alpha', CaseInsensitiveSearch::escapeLike('  Proyek ALPHA  '));
        $this->assertSame('100!%!_uji!!nilai', CaseInsensitiveSearch::escapeLike('100%_Uji!Nilai'));
    }

    public function test_apply_skips_empty_or_whitespace_terms(): void
    {
        $query = Project::query();

        CaseInsensitiveSearch::apply($query, ['name'], '   ');

        $this->assertSame([], $query->getQuery()->wheres);
    }

    public function test_apply_rejects_invalid_column_identifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $query = Project::query();
        CaseInsensitiveSearch::apply($query, ['name; DROP TABLE projects'], 'alpha');
    }
}
