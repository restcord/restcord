<?php

declare(strict_types=1);

/*
 * Copyright 2017 Aaron Scherer
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE
 *
 * @package     restcord/restcord
 * @copyright   Aaron Scherer 2017
 * @license     MIT
 */

namespace RestCord\Tests;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use RestCord\DiscordClient;

final class DiscordClientPropertiesTest extends TestCase
{
    public function testEveryCategoryIsDocumentedAsAPropertyWithItsApiClass(): void
    {
        $this->assertSame($this->registryCategories(), $this->documentedProperties());
    }

    public function testDocumentedPropertiesResolveToTheirApiClass(): void
    {
        $client = new DiscordClient();

        foreach ($this->documentedProperties() as $property => $class) {
            $this->assertInstanceOf($class, $client->{$property}, "\${$property} must resolve to {$class}.");
        }
    }

    /**
     * @return array<string, class-string>
     */
    private function registryCategories(): array
    {
        $registry   = require __DIR__.'/../src/Resources/operations-v10.php';
        $categories = [];
        foreach ($registry['operations'] as $operation) {
            $categories[$operation['category']] = 'RestCord\\Generated\\'.ucfirst($operation['category']).'Api';
        }
        ksort($categories);

        return $categories;
    }

    /**
     * @return array<string, string>
     */
    private function documentedProperties(): array
    {
        $docComment = (string) (new ReflectionClass(DiscordClient::class))->getDocComment();
        preg_match_all('/@property-read\s+Generated\\\\(\w+)\s+\$(\w+)/', $docComment, $matches, PREG_SET_ORDER);

        $properties = [];
        foreach ($matches as [, $class, $property]) {
            $properties[$property] = 'RestCord\\Generated\\'.$class;
        }
        ksort($properties);

        return $properties;
    }
}
