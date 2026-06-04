<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // ЗАЩИТА: Проверяем, что тесты используют только SQLite в памяти
        $connection = DB::getDefaultConnection();
        $database = DB::connection()->getDatabaseName();

        // Если используется не SQLite или не :memory:, выбрасываем исключение
        if ($connection !== 'sqlite' || $database !== ':memory:') {
            throw new \RuntimeException(
                "ОПАСНОСТЬ! Тесты пытаются использовать продакшн базу данных!\n".
                "Connection: {$connection}, Database: {$database}\n".
                "Убедитесь, что в phpunit.xml установлено:\n".
                "<env name=\"DB_CONNECTION\" value=\"sqlite\"/>\n".
                '<env name="DB_DATABASE" value=":memory:"/>'
            );
        }
    }
}
