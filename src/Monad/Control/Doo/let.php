<?php

declare(strict_types=1);

namespace Widmogrod\Monad\Control\Doo;

use FunctionalPHP\FantasyLand\Monad;
use Widmogrod\Monad\Free\MonadFree;
use Widmogrod\Monad\Free\Pure;
use function Widmogrod\Monad\Free\liftF;

/**
 * let :: String -> m a -> MonadFree DooF ()
 *
 * @deprecated Use assign(). PHP 8.6 deprecates "let" as a function name,
 *             so this function is only loaded automatically on PHP < 8.6.
 *             On PHP 8.6 and later, require this file to keep using it.
 */
function let(string $name, Monad $m): MonadFree
{
    return $m instanceof MonadFree
        ? $m->bind(function (Monad $m) use ($name): MonadFree {
            return liftF(new Algebra\Let($name, $m, Pure::of(null)));
        })
        : liftF(new Algebra\Let($name, $m, Pure::of(null)));
}
