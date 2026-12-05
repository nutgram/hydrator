<?php

namespace SergiX44\Hydrator\Annotation;

use ReflectionNamedType;
use ReflectionType;

/**
 * Base class of the attributes that pick which type to hydrate a union-typed property with.
 */
abstract class UnionResolver
{
    /**
     * Called only when $data contains the property.
     *
     * @param string                $propertyName  The key read from $data (the alias, if one is used)
     * @param ReflectionNamedType[] $propertyTypes
     * @param mixed                 $value         The property's value
     * @param array                 $data          The whole object the property belongs to
     *
     * @return ReflectionType
     */
    abstract public function resolve(string $propertyName, array $propertyTypes, mixed $value, array $data): ReflectionType;
}
