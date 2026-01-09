<?php

namespace Arthur\Visitor\Model\Discount;

class CustomerGroup implements VisitableInterface
{
    private $groupCode;
    private $subtotal;

    public function __construct(string $groupCode, float $subtotal)
    {
        $this->groupCode = $groupCode;
        $this->subtotal = $subtotal;
    }

    public function getSubtotal(): float
    {
        return $this->subtotal;
    }

    public function accept(VisitorInterface $visitor): float
    {
        if ($this->groupCode === 'retail') {
            return $visitor->visitRetail($this);
        }

        if ($this->groupCode === 'wholesale') {
            return $visitor->visitWholesale($this);
        }

        return $visitor->visitVip($this);
    }
}
