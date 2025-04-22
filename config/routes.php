<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;


return function (RouteBuilder $routes): void {
    
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
       
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

       
        $builder->connect('/pages/*', 'Pages::display');

        // Motorcycles
        $builder->connect('/motorcycles', ['controller' => 'Motorcycles', 'action' => 'index']);
        $builder->connect('/motorcycles/view/*', ['controller' => 'Motorcycles', 'action' => 'view']);
        $builder->connect('/motorcycles/add', ['controller' => 'Motorcycles', 'action' => 'add']);
        $builder->connect('/motorcycles/edit/*', ['controller' => 'Motorcycles', 'action' => 'edit']);
        $builder->connect('/motorcycles/delete/*', ['controller' => 'Motorcycles', 'action' => 'delete']);

        //Customers
        $builder->connect('/customers', ['controller' => 'Customers', 'action' => 'index']);
        $builder->connect('/customers/view/*', ['controller' => 'Customers', 'action' => 'view']);
        $builder->connect('/customers/add', ['controller' => 'Customers', 'action' => 'add']);
        $builder->connect('/customers/edit/*', ['controller' => 'Customers', 'action' => 'edit']);
        $builder->connect('/customers/delete/*', ['controller' => 'Customers', 'action' => 'delete']);

        //Suppliers
        $builder->connect('/suppliers', ['controller' => 'Suppliers', 'action' => 'index']);
        $builder->connect('/suppliers/view/*', ['controller' => 'Suppliers', 'action' => 'view']);
        $builder->connect('/suppliers/add', ['controller' => 'Suppliers', 'action' => 'add']);
        $builder->connect('/suppliers/edit/*', ['controller' => 'Suppliers', 'action' => 'edit']);
        $builder->connect('/suppliers/delete/*', ['controller' => 'Suppliers', 'action' => 'delete']);

        //Purchases
        $builder->connect('/purchases', ['controller' => 'Purchases', 'action' => 'index']);
        $builder->connect('/purchases/view/*', ['controller' => 'Purchases', 'action' => 'view']);
        $builder->connect('/purchases/add', ['controller' => 'Purchases', 'action' => 'add']);
        $builder->connect('/purchases/edit/*', ['controller' => 'Purchases', 'action' => 'edit']);
        $builder->connect('/purchases/delete/*', ['controller' => 'Purchases', 'action' => 'delete']);

        $builder->scope('/purchases', function (RouteBuilder $builder): void {
            //detail pembelian (index)
            $builder->connect('/details', ['controller' => 'PurchaseDetails', 'action' => 'index']);
                     
            $builder->connect('/details/add', ['controller' => 'PurchaseDetails', 'action' => 'add']);
            
            $builder->connect('/details/edit/:id', ['controller' => 'PurchaseDetails', 'action' => 'edit'])
                ->setPatterns(['id' => '\d+'])
                ->setPass(['id']);
            
            $builder->connect('/details/delete/:id', ['controller' => 'PurchaseDetails', 'action' => 'delete'])
                ->setPatterns(['id' => '\d+'])
                ->setPass(['id']);
        });

        //Sales
        $builder->connect('/sales', ['controller' => 'Sales', 'action' => 'index']);
        $builder->connect('/sales/view/*', ['controller' => 'Sales', 'action' => 'view']);
        $builder->connect('/sales/add', ['controller' => 'Sales', 'action' => 'add']);
        $builder->connect('/sales/edit/*', ['controller' => 'Sales', 'action' => 'edit']);
        $builder->connect('/sales/delete/*', ['controller' => 'Sales', 'action' => 'delete']);

        $builder->scope('/sales', function (RouteBuilder $builder): void {
            //detail penjualan (index)
            $builder->connect('/details', ['controller' => 'SaleDetails', 'action' => 'index']);
            
            $builder->connect('/details/add', ['controller' => 'SaleDetails', 'action' => 'add']);
            
            $builder->connect('/details/edit/:id', ['controller' => 'SaleDetails', 'action' => 'edit'])
                ->setPatterns(['id' => '\d+'])
                ->setPass(['id']);
            
            $builder->connect('/details/delete/:id', ['controller' => 'SaleDetails', 'action' => 'delete'])
                ->setPatterns(['id' => '\d+'])
                ->setPass(['id']);
        });
       
        $builder->fallbacks();
    });

    
};
