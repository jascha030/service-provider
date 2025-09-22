<?php

declare(strict_types=1);

namespace Jascha030\DI\ServiceProvider;

use Closure;

/**
 * Interface describing a common method for providing Services to a PSR-11 Container.
 *
 * @since  1.0.0
 *
 * @see    \Psr\Container\ContainerInterface
 * @see    https://www.php-fig.org/psr/psr-11/
 *
 * @author Jascha van Aalst <contact@jaschavanaalst.nl>
 */
interface ServiceProviderInterface
{
    /**
     * @return iterable<class-string|int|string,callable|Closure>
     */
    public function getFactories(): iterable;
}
