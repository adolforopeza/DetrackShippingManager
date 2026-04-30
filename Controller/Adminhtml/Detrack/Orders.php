<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Controller\Adminhtml\Detrack;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Orders extends Action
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
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->prepend(__('Orders not shipped to Detrack'));
		return $resultPage;
    }
}