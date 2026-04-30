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
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Magento\NegotiableQuote\Api\NegotiableQuoteManagementInterface;
use Magento\NegotiableQuote\Controller\Adminhtml\Quote\AbstractMassAction;
use Magento\NegotiableQuote\Model\ResourceModel\Quote\CollectionFactory;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Ui\Component\MassAction\Filter;

class MassDelete extends AbstractMassAction implements HttpPostActionInterface
{
    public const string ADMIN_RESOURCE = 'Magento_NegotiableQuote::delete';

    /**
     * @param Context $context
     * @param Filter $filter
     * @param CollectionFactory $collectionFactory
     * @param NegotiableQuoteManagementInterface $negotiableQuoteManagement
     * @param CartRepositoryInterface $quoteRepository
     * @param DeleteNegotiableQuote $deleteNegotiableQuote
     */
    public function __construct(
        Context                                  $context,
        Filter                                   $filter,
        CollectionFactory                        $collectionFactory,
        NegotiableQuoteManagementInterface       $negotiableQuoteManagement,
        private readonly CartRepositoryInterface $quoteRepository,
        private readonly DeleteNegotiableQuote   $deleteNegotiableQuote
    )
    {
        parent::__construct($context, $filter, $collectionFactory, $negotiableQuoteManagement);
    }

    /**
     * @inheritDoc
     */
    protected function massAction(AbstractCollection $collection): ResultInterface
    {
        $totalSelectedQuotes = (int)$collection->getSize();
        $countDeletedQuote = 0;
        foreach ($collection as $quoteEntity) {
            try {
                $quote = $this->quoteRepository->get((int)$quoteEntity->getId(), ['*']);
                $this->deleteNegotiableQuote->execute($quote);
                $countDeletedQuote++;
            } catch (Exception) {
                continue;
            }
        }
        $countNonDeletedQuote = $totalSelectedQuotes - $countDeletedQuote;
        if ($countNonDeletedQuote && $countDeletedQuote) {
            $this->messageManager->addErrorMessage(__('%1 quote(s) cannot be deleted.', $countNonDeletedQuote));
        } elseif ($countNonDeletedQuote) {
            $this->messageManager->addErrorMessage(__('You cannot delete the quote(s).'));
        }
        if ($countDeletedQuote) {
            $this->messageManager->addSuccessMessage(__('We deleted %1 quote(s).', $countDeletedQuote));
        }
        $resultRedirect = $this->resultRedirectFactory->create();
        $resultRedirect->setPath($this->getComponentRefererUrl());
        return $resultRedirect;
    }
}
