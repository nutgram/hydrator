<?php

namespace SergiX44\Hydrator\Tests\Fixtures\Resolver;

use Attribute;
use ReflectionType;
use RuntimeException;
use SergiX44\Hydrator\Annotation\UnionResolver;
use SergiX44\Hydrator\Tests\Fixtures\Store\Tag;
use SergiX44\Hydrator\Tests\Fixtures\Store\TagPrice;

/**
 * Picks the type from the sibling "kind" property.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class TagKindResolver extends UnionResolver
{
    public function resolve(string $propertyName, array $propertyTypes, mixed $value, array $data): ReflectionType
    {
        $wanted = $data['kind'] === 'priced' ? TagPrice::class : Tag::class;

        foreach ($propertyTypes as $type) {
            if ($type->getName() === $wanted) {
                return $type;
            }
        }

        throw new RuntimeException('Unable to resolve '.$propertyName);
    }
}
