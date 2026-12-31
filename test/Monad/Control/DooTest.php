<?php

declare(strict_types=1);

namespace test\Monad\Control;

use PHPUnit\Framework\Attributes\RequiresPhp;
use PHPUnit\Framework\TestCase;
use Widmogrod\Monad\Control\Doo\Algebra\Assign;
use Widmogrod\Monad\Identity;
use Widmogrod\Monad\Maybe\Just;
use function Widmogrod\Functional\sequenceM;
use function Widmogrod\Monad\Control\Doo\assign;
use function Widmogrod\Monad\Control\Doo\doo;
use function Widmogrod\Monad\Control\Doo\in;
use function Widmogrod\Monad\Free\foldFree;

class DooTest extends TestCase
{
    public function test_assign_binds_value_of_monad_to_name()
    {
        $result = doo(
            assign('a', Identity::of(2)),
            in(['a'], function (int $a): Identity {
                return Identity::of($a * 10);
            })
        );

        $this->assertEquals(Identity::of(20), $result);
    }

    public function test_assign_binds_result_of_in_to_name()
    {
        $result = doo(
            assign('a', Just::of(1)),
            assign('b', Just::of(3)),
            assign('c', in(['a', 'b'], function (int $a, int $b): Just {
                return Just::of($a + $b);
            })),
            in(['c'], function (int $c): Just {
                return Just::of($c * $c);
            })
        );

        $this->assertEquals(Just::of(16), $result);
    }

    /**
     * let() is deprecated, but stays available before PHP 8.6.
     * It is called by name, because PHP 8.6 deprecates `use function ...\let`.
     */
    #[RequiresPhp('< 8.6')]
    public function test_deprecated_let_still_works_before_php_8_6()
    {
        $let = 'Widmogrod\Monad\Control\Doo\let';

        $result = doo(
            $let('a', Identity::of(1)),
            $let('b', in(['a'], function (int $a): Identity {
                return Identity::of($a + 2);
            })),
            in(['a', 'b'], function (int $a, int $b): Identity {
                return Identity::of($a * $b);
            })
        );
        $this->assertEquals(Identity::of(3), $result);

        // Custom interpreters that match the Let class keep working.
        $seen = [];
        foldFree(function ($f) use (&$seen) {
            $seen[] = get_class($f);

            return $f->patternMatched(function (string $name, $m, $next) {
                return Identity::of($next);
            });
        }, sequenceM($let('a', Identity::of(1)), $let('b', Identity::of(2))), Identity::of);

        $this->assertSame(['Widmogrod\Monad\Control\Doo\Algebra\Let', 'Widmogrod\Monad\Control\Doo\Algebra\Let'], $seen);
        $this->assertTrue(is_a('Widmogrod\Monad\Control\Doo\Algebra\Let', Assign::class, true));
    }

    /**
     * PHP 8.6 deprecates `let` as a function and class name,
     * so the library must not declare or load such symbols there.
     */
    #[RequiresPhp('>= 8.6')]
    public function test_no_symbol_named_let_is_loaded_on_php_8_6()
    {
        doo(assign('a', Identity::of(1)), in(['a'], function (int $a): Identity {
            return Identity::of($a);
        }));

        $this->assertFalse(function_exists('Widmogrod\Monad\Control\Doo\let'));
        $this->assertFalse(class_exists('Widmogrod\Monad\Control\Doo\Algebra\Let', false));
    }
}
