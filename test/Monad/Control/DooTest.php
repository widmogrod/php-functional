<?php

declare(strict_types=1);

namespace test\Monad\Control;

use PHPUnit\Framework\TestCase;
use Widmogrod\Monad\Identity;
use Widmogrod\Monad\Maybe\Just;
use function Widmogrod\Monad\Control\Doo\assign;
use function Widmogrod\Monad\Control\Doo\doo;
use function Widmogrod\Monad\Control\Doo\in;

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
     * PHP 8.6 deprecates `let` as a function and class name,
     * so the library must not declare such symbols.
     */
    public function test_no_symbol_named_let_is_declared()
    {
        $this->assertFalse(function_exists('Widmogrod\Monad\Control\Doo\let'));
        $this->assertFalse(class_exists('Widmogrod\Monad\Control\Doo\Algebra\Let'));
    }
}
