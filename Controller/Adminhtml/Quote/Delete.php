<?php
/**
 * Aimane Couissi - https://aimanecouissi.com
 * Copyright © Aimane Couissi 2026–present. All rights reserved.
 * Licensed under the MIT License. See LICENSE for details.
 */

declare(strict_types=1);

namespace AimaneCouissi\NegotiableQuoteDeleteAdminUi\Controller\Adminhtml\Quote;

use AimaneCouissi\NegotiableQuoteDeleteAdminUi\Model\Quote\DeleteNegotiableQuote;
use Exception;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\NegotiableQuote\Api\NegotiableQuoteManagementInterface;
use Magento\NegotiableQuote\Controller\Adminhtml\Quote;
use Magento\Quote\Api\CartRepositoryInterface;
use Psr\Log\LoggerInterface;

class Delete extends Quote implements HttpGetActionInterface
{
    public const string ADMIN_RESOURCE = 'Magento_NegotiableQuote::delete';

    /**
     * @param Context $context
     * @param LoggerInterface $logger
     * @param CartRepositoryInterface $quoteRepository
     * @param NegotiableQuoteManagementInterface $negotiableQuoteManagement
     * @param DeleteNegotiableQuote $deleteNegotiableQuote
     */
    public function __construct(
        Context                                $context,
        LoggerInterface                        $logger,
        CartRepositoryInterface                $quoteRepository,
        NegotiableQuoteManagementInterface     $negotiableQuoteManagement,
        private readonly DeleteNegotiableQuote $deleteNegotiableQuote
    )
    {
        parent::__construct($context, $logger, $quoteRepository, $negotiableQuoteManagement);
    }

    /**
     * @inheritDoc
     */
    public function execute(): ResultInterface
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $resultRedirect->setPath('*/*/index');
        $quote = $this->getQuote();
        if (!$quote) {
            return $resultRedirect;
        }
        try {
            $this->deleteNegotiableQuote->execute($quote);
            $this->messageManager->addSuccessMessage(__('You deleted the quote.'));
        } catch (Exception $e) {
            $this->logger->critical($e);
            $this->messageManager->addErrorMessage(__('Something went wrong during quote deleting.'));
        }
        return $resultRedirect;
    }
}
