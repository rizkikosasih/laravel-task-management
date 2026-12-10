<?php

declare(strict_types=1);

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

final class CaseInsensitiveSearch
{
    public static function escapeLike(string $term): string
    {
        return str_replace(
            ['!', '%', '_'],
            ['!!', '!%', '!_'],
            mb_strtolower(trim($term)),
        );
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $columns
     * @return Builder<TModel>
     */
    public static function apply(Builder $query, array $columns, string $term): Builder
    {
        $escaped = self::escapeLike($term);

        if ($escaped === '' || $columns === []) {
            return $query;
        }

        $wrappedColumns = [];
        $grammar = $query->getQuery()->getGrammar();

        foreach ($columns as $column) {
            if (preg_match('/^[a-zA-Z_][a-zA-Z0-9_.]*$/', $column) !== 1) {
                throw new InvalidArgumentException('Invalid search column identifier.');
            }

            $wrappedColumns[] = $grammar->wrap($column);
        }

        $pattern = '%'.$escaped.'%';

        return $query->where(static function (Builder $subQuery) use ($wrappedColumns, $pattern): void {
            foreach ($wrappedColumns as $index => $wrapped) {
                $sql = "LOWER({$wrapped}) LIKE ? ESCAPE '!'";

                if ($index === 0) {
                    $subQuery->whereRaw($sql, [$pattern]);
                } else {
                    $subQuery->orWhereRaw($sql, [$pattern]);
                }
            }
        });
    }
}
