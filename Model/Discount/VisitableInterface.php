<?php

namespace Arthur\Visitor\Model\Discount;

interface VisitableInterface
{
    public function accept(VisitorInterface $visitor): float;
}
