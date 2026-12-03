<?php

/**
 * This file is part of the Phalcon API.
 *
 * (c) Phalcon Team <team@phalcon.io>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

declare(strict_types=1);

use SebastianBergmann\CodeCoverage\CodeCoverage;
use SebastianBergmann\CodeCoverage\Driver\Selector;
use SebastianBergmann\CodeCoverage\Filter;
use SebastianBergmann\CodeCoverage\Report\PHP;

/**
 * Router for `php -S` that records the code coverage of each request. The api
 * suite sends its requests to that server, and the phpunit process cannot
 * measure a different process. The server does not use `auto_prepend_file`
 * with a router script, thus this file wraps `.htrouter.php`.
 * `composer test-coverage` merges the files it writes with the phpunit data.
 */
(static function (): void {
    $root = dirname(__DIR__, 2);

    require_once $root . '/vendor/autoload.php';

    $filter = new Filter();
    $filter->includeDirectory($root . '/src');

    $coverage = new CodeCoverage((new Selector())->forLineCoverage($filter), $filter);
    $coverage->cacheStaticAnalysis($root . '/tests/_output/.coverage-cache');
    $coverage->start('api');

    register_shutdown_function(
        static function () use ($coverage, $root): void {
            $coverage->stop();
            (new PHP())->process(
                $coverage,
                $root . '/tests/_output/cov/' . bin2hex(random_bytes(8)) . '.cov'
            );
        }
    );
})();

return require dirname(__DIR__, 2) . '/.htrouter.php';
