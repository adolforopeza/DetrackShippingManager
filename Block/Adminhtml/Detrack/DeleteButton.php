<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Block\Adminhtml\Detrack;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use Magento\Backend\Block\Widget\Context;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;

class DeleteButton extends GenericButton implements ButtonProviderInterface
{
    /**
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;

    /**
     * @var SearchCriteriaBuilder
     */
    protected $searchCriteriaBuilder;

    /**
     * @param Context $context
     * @param OrderRepositoryInterface $orderRepository
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     */
    public function __construct(
        Context $context,
        OrderRepositoryInterface $orderRepository,
        SearchCriteriaBuilder $searchCriteriaBuilder
    ) {
        parent::__construct($context);
        $this->orderRepository = $orderRepository;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
    }

    /**
     * @return array
     */
    public function getButtonData()
    {
        $detrackId = $this->getModelId(); 
        if (!$detrackId) {
            return [];
        }

        try {
            $parts = explode('-', (string)$detrackId);
            $orderIncrementId = end($parts);

            if ($orderIncrementId) {
                $searchCriteria = $this->searchCriteriaBuilder
                    ->addFilter('increment_id', $orderIncrementId)
                    ->create();
                
                $orderList = $this->orderRepository->getList($searchCriteria);
                $orders = $orderList->getItems();

                if (count($orders) > 0) {
                    $order = reset($orders);
                    $detrackStatus = $order->getData('detrack_status');

                    if ($detrackStatus && (strtolower((string)$detrackStatus) === 'completed' || strtolower((string)$detrackStatus) === 'complete' || strtolower((string)$detrackStatus) === 'Complete' || strtolower((string)$detrackStatus) === 'Completed')) {
                        return [];
                    }
                }
            }
        } catch (\Exception $e) {

        }

        $deleteUrl = $this->getUrl('*/*/delete', ['detrack_id' => $detrackId]);

        return [
            'label'      => __('Delete'),
            'class'      => 'delete',
            'sort_order' => 20,
            'on_click'   => sprintf(
                "deleteConfirm('%s', '%s', {data: {}})",
                __('Are you sure you want to delete this delivery from Detrack?'),
                $deleteUrl
            ),
        ];
    }
}