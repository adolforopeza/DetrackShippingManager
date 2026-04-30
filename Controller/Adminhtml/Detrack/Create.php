<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Controller\Adminhtml\Detrack;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Create extends Action
{
    /**
	 * ACL resource id
	 */
    const ADMIN_RESOURCE = 'Aoropeza_DetrackShippingManager::detrack';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * Constructor
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * Index action
     *
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        $detrackId = $this->getRequest()->getParam('detrack_id');
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->prepend(__('New Detrack Delivery # %1', $detrackId));

        return $resultPage;
    }
}