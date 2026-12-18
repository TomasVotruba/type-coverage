<?php

declare(strict_types=1);

namespace TomasVotruba\TypeCoverage\Tests\Collectors;

use Iterator;
use PHPStan\Collectors\CollectorWithPaths;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TomasVotruba\TypeCoverage\Collectors\ConstantTypeDeclarationCollector;
use TomasVotruba\TypeCoverage\Collectors\ParamTypeDeclarationCollector;
use TomasVotruba\TypeCoverage\Collectors\PropertyTypeDeclarationCollector;
use TomasVotruba\TypeCoverage\Collectors\ReturnTypeDeclarationCollector;

final class CollectorWithPathsTest extends TestCase
{
    /**
     * @param class-string $collectorClass
     * @param array<string, mixed> $data
     */
    #[DataProvider('provideData')]
    public function testTraitFilePathIsTransformed(string $collectorClass, array $data): void
    {
        $this->assertTrue(is_a($collectorClass, CollectorWithPaths::class, true));

        $relativeData = $collectorClass::transformCollectedDataPaths(
            $data,
            static fn (string $path): string => substr($path, strlen('/project/'))
        );
        $this->assertSame(array_merge($data, [
            'traitFilePath' => 'src/SomeTrait.php',
        ]), $relativeData);

        $restoredData = $collectorClass::transformCollectedDataPaths(
            $relativeData,
            static fn (string $path): string => '/project/' . $path
        );
        $this->assertSame($data, $restoredData);
    }

    /**
     * @param class-string $collectorClass
     * @param array<string, mixed> $data
     */
    #[DataProvider('provideData')]
    public function testNullTraitFilePathIsKept(string $collectorClass, array $data): void
    {
        $this->assertTrue(is_a($collectorClass, CollectorWithPaths::class, true));

        $data['traitFilePath'] = null;

        $this->assertSame($data, $collectorClass::transformCollectedDataPaths(
            $data,
            static fn (string $path): string => 'changed/' . $path
        ));
    }

    /**
     * @return Iterator<string, array{class-string, array<string, mixed>}>
     */
    public static function provideData(): Iterator
    {
        $data = [
            'count' => 2,
            'missingLines' => [9, 14],
            'traitFilePath' => '/project/src/SomeTrait.php',
        ];

        yield 'constant' => [ConstantTypeDeclarationCollector::class, $data];
        yield 'property' => [PropertyTypeDeclarationCollector::class, $data];

        $data['startFilePos'] = 120;

        yield 'param' => [ParamTypeDeclarationCollector::class, $data];
        yield 'return' => [ReturnTypeDeclarationCollector::class, $data];
    }
}
