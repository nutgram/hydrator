<?php

namespace SergiX44\Hydrator\Annotation;

use Attribute;
use ReflectionException;
use ReflectionNamedType;
use ReflectionType;
use RuntimeException;

use function is_array;

/**
 * @Annotation
 * @Target({"PROPERTY"})
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class UnionResolver
{
    /**
     * Picks the type to hydrate a union-typed property with.
     *
     * @param string                $propertyName  The key read from $data (the alias, if one is used)
     * @param ReflectionNamedType[] $propertyTypes
     * @param mixed                 $value         The property's value, or null when the key is missing from $data
     * @param array                 $data          The whole object the property belongs to
     *
     * @throws ReflectionException
     *
     * @return ReflectionType
     */
    public function resolveValue(string $propertyName, array $propertyTypes, mixed $value, array $data): ReflectionType
    {
        return $this->resolve($propertyName, $propertyTypes, is_array($value) ? $value : $data);
    }

    /**
     * @deprecated Override resolveValue() instead. This method receives the property's value when it is an array
     *             and the whole object otherwise, so it cannot tell an object value from its parent.
     *
     * @param string                $propertyName
     * @param ReflectionNamedType[] $propertyTypes
     * @param array                 $data
     *
     * @throws ReflectionException
     *
     * @return ReflectionType
     */
    public function resolve(string $propertyName, array $propertyTypes, array $data): ReflectionType
    {
        throw new RuntimeException('This class is meant to be extended to provide your own UnionResolver logic.');
    }
}
