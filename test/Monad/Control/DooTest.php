<?php

declare(strict_types=1);

namespace test\Monad\Control;

use PHPUnit\Framework\TestCase;
use Widmogrod\Monad\Either\Left;
use Widmogrod\Monad\Either\Right;
use Widmogrod\Monad\Identity;
use Widmogrod\Monad\IO;
use Widmogrod\Monad\Maybe\Just;
use Widmogrod\Monad\Maybe\Nothing;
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

    public function test_assign_of_nothing_stops_the_program()
    {
        $called = false;
        $result = doo(
            assign('a', Just::of(1)),
            assign('b', Nothing::of(null)),
            in(['a', 'b'], function ($a, $b) use (&$called): Just {
                $called = true;

                return Just::of($a + $b);
            })
        );

        $this->assertInstanceOf(Nothing::class, $result);
        $this->assertFalse($called);
    }

    public function test_assign_of_nothing_returned_by_in_stops_the_program()
    {
        $called = false;
        $result = doo(
            assign('a', Just::of(1)),
            assign('b', in(['a'], function (int $a): Nothing {
                return Nothing::of(null);
            })),
            in(['b'], function ($b) use (&$called): Just {
                $called = true;

                return Just::of($b);
            })
        );

        $this->assertInstanceOf(Nothing::class, $result);
        $this->assertFalse($called);
    }

    public function test_assign_of_left_stops_the_program()
    {
        $result = doo(
            assign('a', Right::of(1)),
            assign('b', Left::of('error')),
            in(['a', 'b'], function ($a, $b): Right {
                return Right::of($a + $b);
            })
        );

        $this->assertEquals(Left::of('error'), $result);
    }

    public function test_assign_of_right_runs_the_program()
    {
        $result = doo(
            assign('a', Right::of(1)),
            assign('b', Right::of(2)),
            in(['a', 'b'], function (int $a, int $b): Right {
                return Right::of($a + $b);
            })
        );

        $this->assertEquals(Right::of(3), $result);
    }

    public function test_assign_of_io_is_lazy()
    {
        $effects = [];
        $result = doo(
            assign('a', IO::of(function () use (&$effects) {
                $effects[] = 'a';

                return 1;
            })),
            assign('b', IO::of(function () use (&$effects) {
                $effects[] = 'b';

                return 2;
            })),
            in(['a', 'b'], function (int $a, int $b) use (&$effects): IO {
                return IO::of(function () use ($a, $b, &$effects) {
                    $effects[] = 'in';

                    return $a + $b;
                });
            })
        );

        $this->assertInstanceOf(IO::class, $result);
        $this->assertSame([], $effects);
        $this->assertSame(3, $result->run());
        $this->assertSame(['a', 'b', 'in'], $effects);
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
