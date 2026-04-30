<?php
/**
 * Aimane Couissi - https://aimanecouissi.com
 * Copyright © Aimane Couissi 2026–present. All rights reserved.
 * Licensed under the MIT License. See LICENSE for details.
 */

declare(strict_types=1);

namespace AimaneCouissi\NegotiableQuoteDeleteAdminUi\Plugin\Magento\NegotiableQuote\Block\Adminhtml\Quote;

use Magento\Framework\View\LayoutInterface;
use Magento\NegotiableQuote\Block\Adminhtml\Quote\View;

class ViewPlugin
{
    private const string ACL_RESOURCE = 'Magento_NegotiableQuote::delete';

    /**
     * @param View $subject
     * @param LayoutInterface $layout
     * @return LayoutInterface[]
     */
    public function beforeSetLayout(View $subject, LayoutInterface $layout): array
    {
        $quoteId = (int)$subject->getRequest()->getParam('quote_id');
        if (!$quoteId || !$subject->getAuthorization()->isAllowed(self::ACL_RESOURCE)) {
            return [$layout];
        }
        $subject->addButton('quote_delete', $this->buildDeleteButtonData($subject));
        return [$layout];
    }

    /**
     * @param View $subject
     * @return array
     */
    private function buildDeleteButtonData(View $subject): array
    {
        $buttonData = [
            'label' => __('Delete'),
            'class' => 'delete',
            'sort_order' => 46,
        ];
        $deleteUrl = $subject->getUrl('quotes/quote/delete');
        $confirmationMsg = __('Are you sure you want to delete this quote?');
        $buttonData['onclick'] = "confirmSetLocation('$confirmationMsg', '$deleteUrl')";
        return $buttonData;
    }
}
