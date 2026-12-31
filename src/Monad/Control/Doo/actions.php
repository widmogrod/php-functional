<?php

declare(strict_types=1);

namespace Widmogrod\Monad\Control\Doo;

use FunctionalPHP\FantasyLand\Monad;
use Widmogrod\Monad\Free\MonadFree;
use Widmogrod\Monad\Free\Pure;
use function Widmogrod\Monad\Free\liftF;

/**
 * assign :: String -> m a -> MonadFree DooF ()
 *
 * Bind the value of monad `$m` to `$name`, so it can be read later with `in()`.
 * Equivalent of `name <- m` in Haskell's do notation.
 *
 * Replaces `let()`, because PHP 8.6 deprecates `let` as a function and class name.
 */
function assign(string $name, Monad $m): MonadFree
{
    return $m instanceof MonadFree
        ? $m->bind(function (Monad $m) use ($name): MonadFree {
            return liftF(new Algebra\Assign($name, $m, Pure::of(null)));
        })
        : liftF(new Algebra\Assign($name, $m, Pure::of(null)));
}

function in(array $names, callable $fn): MonadFree
{
    return liftF(new Algebra\In($names, $fn, Pure::of));
}

// PHP 8.6 deprecates "let" as a function name, even when the function is only declared.
// So the deprecated let() is only loaded on older PHP versions.
if (\PHP_VERSION_ID < 80600) {
    require_once __DIR__ . '/let.php';
}
