<?php

require_once __DIR__ . '/../src/Autoloader.php';

use KaririCode\Autoload\Autoloader;
use KaririCode\Test;
use KaririCode\TestTwo;
use ThirdParty\Component\ThirdPartyComponent; 

Autoloader::register();

// Adiciona o namespace e o caminho para o diretório src
Autoloader::addNamespacePrefix('KaririCode\\', __DIR__ . '/../src');

$test = new Test();
$test->sayHello();

$testTwo = new TestTwo();
$testTwo->sayHello();

// Testa o fallback do autoloader com o componente de terceiros
ThirdPartyComponent::displayMessage();

Autoloader::unregister();
