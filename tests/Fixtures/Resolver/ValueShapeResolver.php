<?php

namespace SergiX44\Hydrator\Tests\Fixtures\Resolver;

use Attribute;
use ReflectionType;
use RuntimeException;
use SergiX44\Hydrator\Annotation\UnionResolver;

/**
 * Picks string, array (a list) or the union's class (an associative array or object) from the value's shape.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class ValueShapeResolver extends UnionResolver
{
    public function resolveValue(string $propertyName, array $propertyTypes, mixed $value, array $data): ReflectionType
    {
        foreach ($propertyTypes as $type) {
            $matches = match ($type->getName()) {
                'string' => is_string($value),
                'array'  => is_array($value) && array_is_list($value),
                default  => (is_array($value) && !array_is_list($value)) || is_object($value),
            };

            if ($matches) {
                return $type;
            }
        }

        throw new RuntimeException('Unable to resolve '.$propertyName);
    }
}
