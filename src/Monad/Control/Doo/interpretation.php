<?php

declare(strict_types=1);

namespace Widmogrod\Monad\Control\Doo;

use FunctionalPHP\FantasyLand\Monad;
use Widmogrod\Monad\Control\Doo\Algebra\Assign;
use Widmogrod\Monad\Control\Doo\Algebra\DooF;
use Widmogrod\Monad\Control\Doo\Algebra\In;
use Widmogrod\Monad\Control\Doo\Registry\Registry;
use Widmogrod\Monad\Free\MonadFree;
use Widmogrod\Monad\Free\Pure;
use Widmogrod\Monad\Reader;
use Widmogrod\Useful\PatternNotMatchedError;
use function Widmogrod\Functional\sequenceM;
use function Widmogrod\Monad\Free\foldFree;
use function Widmogrod\Monad\Reader\runReader;
use function Widmogrod\Useful\matchPatterns;
use const Widmogrod\Monad\Reader\pure;

/**
 * @var callable
 */
const interpretation = 'Widmogrod\Monad\Control\Doo\interpretation';

/**
 * interpretationOfDoo :: DooF f -> Reader Registry MonadFree
 *
 * @param  DooF   $f
 * @return Reader
 *
 * @throws PatternNotMatchedError
 */
function interpretation(DooF $f)
{
    return matchPatterns([
        // assign(name, m) followed by the rest of the program means `m >>= \name -> rest`.
        // The rest of the program runs inside m's bind, so a monad whose bind
        // does not call the function (Nothing, Left, ...) stops the program,
        // and a lazy monad (IO, ...) runs the rest only when it is run itself.
        // The value is set on a copy of the registry, so a lazy monad can run
        // the program again, or retry it after a failure, without redeclaring names.
        Assign::class => function (string $name, Monad $m, MonadFree $next): Reader {
            return Reader::of(function (Registry $registry) use ($name, $m, $next) {
                return Pure::of($m->bind(function ($v) use ($name, $next, $registry) {
                    $scope = clone $registry;
                    $scope->set($name, $v);

                    return runReader(foldFree(interpretation, $next, pure), $scope);
                }));
            });
        },
        In::class => function (array $names, callable $fn, callable $next): Reader {
            return Reader::of(function (Registry $registry) use ($names, $fn, $next) {
                $args = array_map([$registry, 'get'], $names);

                return $next($fn(...$args));
            });
        },
    ], $f);
}

function doo(MonadFree ...$operation)
{
    $registry = new Registry();

    return runReader(
        foldFree(interpretation, sequenceM(...$operation), pure),
        $registry
    );
}
