<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');
$routes->get('tentang', 'About::about');
$routes->get('kontak', 'Home::contact');
$routes->get('menu', 'Menu::index');
$routes->get('berita', 'News::index');
$routes->get('toko', 'Store::index');
$routes->get('karir', 'Career::index');