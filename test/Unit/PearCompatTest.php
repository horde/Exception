<?php

declare(strict_types=1);

/**
 * Copyright 2026 The Horde Project (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 *
 * @category Horde
 * @package  Exception
 * @license  http://www.horde.org/licenses/lgpl21 LGPL-2.1
 */

namespace Horde\Exception\Test\Unit;

use Horde\Exception\Pear;
use Horde\Exception\PearCompat;
use Horde\Exception\PearError;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * The global PEAR shim and Horde\Exception\Pear must be usable in the same
 * process; PHP class names are case-insensitive.
 */
#[CoversClass(PearCompat::class)]
class PearCompatTest extends TestCase
{
    public function testPearCompatAndPearExceptionCoexist(): void
    {
        $error = PearCompat::raiseError('legacy failure', 42);
        $this->assertSame('legacy failure', $error->getMessage());
        $this->assertSame(42, $error->getCode());
        $this->assertTrue(PearCompat::isError(new PearError('x')));
        $this->assertFalse(PearCompat::isError('no error'));

        try {
            Pear::catchError($error);
            $this->fail('Pear::catchError() did not throw');
        } catch (Pear $e) {
            $this->assertSame('legacy failure', $e->getMessage());
            $this->assertSame(42, $e->getCode());
        }
    }

    public function testGlobalPearShimExtendsPearCompat(): void
    {
        if (class_exists(\PEAR::class, false) && !is_subclass_of(\PEAR::class, PearCompat::class)) {
            $this->markTestSkipped('The PEAR package from include_path is loaded instead of the shim');
        }
        $this->assertTrue(is_subclass_of(\PEAR::class, PearCompat::class));
        $this->assertFalse(is_a(\PEAR::class, Pear::class, true));
    }
}
