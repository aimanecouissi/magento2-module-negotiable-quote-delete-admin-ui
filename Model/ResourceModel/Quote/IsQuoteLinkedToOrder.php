<?php
/**
 * Aimane Couissi - https://aimanecouissi.com
 * Copyright © Aimane Couissi 2026–present. All rights reserved.
 * Licensed under the MIT License. See LICENSE for details.
 */

declare(strict_types=1);

namespace AimaneCouissi\NegotiableQuoteDeleteAdminUi\Model\ResourceModel\Quote;

use Magento\Framework\App\ResourceConnection;
use Magento\Sales\Api\Data\OrderInterface;

class IsQuoteLinkedToOrder
{
    /**
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(private readonly ResourceConnection $resourceConnection)
    {
    }

    /**
     * @param int $quoteId
     * @return bool
     */
    public function execute(int $quoteId): bool
    {
        if ($quoteId <= 0) {
            return false;
        }
        $connection = $this->resourceConnection->getConnection();
        $select = $connection->select()
            ->from(
                $this->resourceConnection->getTableName('sales_order'),
                [OrderInterface::ENTITY_ID]
            )
            ->where(OrderInterface::QUOTE_ID . ' = ?', $quoteId)
            ->limit(1);
        return (bool)$connection->fetchOne($select);
    }
}
