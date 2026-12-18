<?php

declare(strict_types=1);

namespace TomasVotruba\TypeCoverage\Collectors;

trait TransformsTraitFilePath
{
    /**
     * @param array{count: int, missingLines: list<int>, traitFilePath: string|null, startFilePos?: int} $data
     * @param callable(string): string $transformPath
     * @return array{count: int, missingLines: list<int>, traitFilePath: string|null, startFilePos?: int}
     */
    public static function transformCollectedDataPaths($data, callable $transformPath): array
    {
        if ($data['traitFilePath'] !== null) {
            $data['traitFilePath'] = $transformPath($data['traitFilePath']);
        }

        return $data;
    }
}
