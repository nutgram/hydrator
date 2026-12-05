<?php

namespace SergiX44\Hydrator\Tests\Fixtures;

use SergiX44\Hydrator\Resolver\EnumOrScalar;

final class ObjectWithOptionalEnumUnion
{
    public array $other = [];

    #[EnumOrScalar]
    public StringableEnum|string $value = StringableEnum::foo;
}
