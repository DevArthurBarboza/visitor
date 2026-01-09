<?php

namespace Arthur\Visitor\Model\Discount;

class VipVisitor implements VisitorInterface
{
    public function visitRetail(CustomerGroup $group): float
    {
        return 0;
    }

    public function visitWholesale(CustomerGroup $group): float
    {
        return 0;
    }

    public function visitVip(CustomerGroup $group): float
    {
        return $group->getSubtotal() * 0.20;
    }
}
