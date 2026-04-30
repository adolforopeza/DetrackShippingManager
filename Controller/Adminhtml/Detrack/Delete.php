<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Controller\Adminhtml\Detrack;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Aoropeza\DetrackShippingManager\Service\Detrack;

class Delete extends Action
{
    const ADMIN_RESOURCE = 'Aoropeza_DetrackShippingManager::detrack';

    /**
     * @var Detrack
     */
    protected Detrack $detrack;

    /**
     * @param Context $context
     * @param Detrack $detrack
     */
    public function __construct(
        Context $context,
        Detrack $detrack
    ) {
        parent::__construct($context);
        $this->detrack = $detrack;
    }

    /**
     * Delete action - removes delivery from Detrack API
     *
     * @return \Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        /** @var \Magento\Framework\Controller\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();

        $detrackId = $this->getRequest()->getParam('detrack_id');

        if (!$detrackId) {
            $this->messageManager->addErrorMessage(__('Invalid Detrack ID.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            $this->detrack->deleteDelivery($detrackId);

            $this->messageManager->addSuccessMessage(
                __('Delivery %1 has been deleted successfully.', $detrackId)
            );
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        return $resultRedirect->setPath('*/*/');
    }
}
