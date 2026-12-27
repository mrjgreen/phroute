<?php

namespace Phroute\Phroute\Dispatcher;

use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\RouteCollector;
use PHPUnit\Framework\TestCase;

class PositionalArgumentsTest extends TestCase
{
    public function testRouteVariablesArePassedInRouteOrderRegardlessOfParameterNames()
    {
        $router = new RouteCollector();
        $router->get('/users/{first}/{second}', function ($second, $first) {
            return array($second, $first);
        });

        $dispatcher = new Dispatcher($router->getData());
        $this->assertSame(array('one', 'two'), $dispatcher->dispatch('GET', '/users/one/two'));
    }

    public function testOmittedOptionalRouteVariableUsesHandlerDefault()
    {
        $router = new RouteCollector();
        $router->get('/users/{id}/{suffix}?', function ($value, $optional = 'default') {
            return array($value, $optional);
        });

        $dispatcher = new Dispatcher($router->getData());
        $this->assertSame(array('42', 'default'), $dispatcher->dispatch('GET', '/users/42'));
        $this->assertSame(array('42', 'extra'), $dispatcher->dispatch('GET', '/users/42/extra'));
    }
}
