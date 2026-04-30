<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Controller\Adminhtml\Detrack;

use Aoropeza\DetrackShippingManager\Service\Detrack;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;

class Save extends Action implements HttpPostActionInterface
{
    /** @var Detrack */
    private $detrack;

    /**
     * @param Context $context
     * @param Detrack $detrack
     */
    public function __construct(
        Context $context,
        Detrack $detrack
    ) {
        $this->detrack = $detrack;
        parent::__construct($context);
    }

    /**
     * @return Redirect
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $postData = $this->getRequest()->getPostValue();

        $data = $postData['data'] ?? $postData;
        if (!$data || !isset($data['do'])) {
            $this->messageManager->addErrorMessage(__('Invalid data provided.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            // Fields to exclude from API payload
            $excludeFields = ['form_key', 'namespace', 'detrack_id'];
            $apiPayload = array_filter(
                $data,
                function ($key) use ($excludeFields) {
                    return !in_array($key, $excludeFields);
                },
                ARRAY_FILTER_USE_KEY
            );

            $this->detrack->updateDelivery($data);
            $this->messageManager->addSuccessMessage(__('Delivery updated successfully in Detrack.'));
            
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            return $resultRedirect->setPath('*/*/edit', ['detrack_id' => $data['do']]);
        }

        return $resultRedirect->setPath('*/*/');
    }
}
