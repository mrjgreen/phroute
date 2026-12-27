<?php

namespace Phroute\Phroute\Dispatcher;

use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\Exception\BadRouteException;
use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\RouteParser;
use PHPUnit\Framework\TestCase;

class MissingFilterTest extends TestCase
{
    /**
     * @dataProvider missingFilters
     */
    public function testMissingFiltersFailBeforeExecutingAnyHandlers($type, $grouped)
    {
        $router = new RouteCollector(new RouteParser);
        $executed = false;
        $router->filter('registered', function () use (&$executed) {
            $executed = true;
        });

        $addRoute = function ($router) use (&$executed, $type, $grouped) {
            $router->get('/protected', function () use (&$executed) {
                $executed = true;
            }, $grouped ? array() : array($type => array('registered', 'missing')));
        };

        if ($grouped) {
            $router->group(array($type => array('registered', 'missing')), $addRoute);
        } else {
            $addRoute($router);
        }

        try {
            (new Dispatcher($router->getData()))->dispatch('GET', '/protected');
            $this->fail('A missing filter should cause an exception');
        } catch (BadRouteException $exception) {
            $this->assertSame("Filter 'missing' is not registered", $exception->getMessage());
        }

        $this->assertFalse($executed);
    }

    public function missingFilters()
    {
        return array(
            array('before', false),
            array('after', false),
            array('before', true),
            array('after', true),
        );
    }
}
