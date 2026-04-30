<?php
/**
 * Aimane Couissi - https://aimanecouissi.com
 * Copyright © Aimane Couissi 2026–present. All rights reserved.
 * Licensed under the MIT License. See LICENSE for details.
 */

declare(strict_types=1);

namespace AimaneCouissi\NegotiableQuoteDeleteAdminUi\Model\Quote;

use AimaneCouissi\NegotiableQuoteDeleteAdminUi\Model\ResourceModel\Quote\IsQuoteLinkedToOrder;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\NegotiableQuote\Api\NegotiableQuoteRepositoryInterface;
use Magento\NegotiableQuote\Model\ResourceModel\QuoteGridInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\CartInterface;

class DeleteNegotiableQuote
{
    /**
     * @param NegotiableQuoteRepositoryInterface $negotiableQuoteRepository
     * @param QuoteGridInterface $quoteGrid
     * @param CartRepositoryInterface $quoteRepository
     * @param IsQuoteLinkedToOrder $isQuoteLinkedToOrder
     */
    public function __construct(
        private readonly NegotiableQuoteRepositoryInterface $negotiableQuoteRepository,
        private readonly QuoteGridInterface                 $quoteGrid,
        private readonly CartRepositoryInterface            $quoteRepository,
        private readonly IsQuoteLinkedToOrder               $isQuoteLinkedToOrder
    )
    {
    }

    /**
     * @param CartInterface $quote
     * @return void
     */
    public function execute(CartInterface $quote): void
    {
        $quoteId = (int)$quote->getId();
        if ($quoteId <= 0) {
            return;
        }
        $negotiableQuote = $this->negotiableQuoteRepository->getById($quoteId);
        $this->negotiableQuoteRepository->delete($negotiableQuote);
        $this->quoteGrid->remove($quote);
        if ($this->isQuoteLinkedToOrder->execute($quoteId)) {
            return;
        }
        try {
            $baseQuote = $this->quoteRepository->get($quoteId, ['*']);
            $this->quoteRepository->delete($baseQuote);
        } catch (NoSuchEntityException) {
            return;
        }
    }
}
