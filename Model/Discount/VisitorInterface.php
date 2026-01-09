<?php

namespace Arthur\Visitor\Model\Discount;

interface VisitorInterface
{
    public function visitRetail(CustomerGroup $group): float;
    public function visitWholesale(CustomerGroup $group): float;
    public function visitVip(CustomerGroup $group): float;
}
