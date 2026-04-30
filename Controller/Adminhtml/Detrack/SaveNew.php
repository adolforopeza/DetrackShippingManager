<?php

declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Controller\Adminhtml\Detrack;

use Aoropeza\DetrackShippingManager\Helper\Settings;
use Aoropeza\DetrackShippingManager\Service\Detrack;
use DateTime;
use Exception;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Catalog\Model\ProductRepository;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\DB\Transaction;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Model\Order\Shipment\TrackFactory;
use Magento\Sales\Model\Order\ShipmentFactory;
use Magento\Sales\Model\Order\ShipmentRepository;
use Magento\Sales\Model\OrderRepository;

class SaveNew extends Action implements HttpPostActionInterface {

    /**
     * 
     * @var SearchCriteriaBuilder
     */
    protected SearchCriteriaBuilder $searchCriteriaBuilder;

    /**
     * 
     * @var OrderRepository
     */
    protected OrderRepository $orderRepository;

    /**
     * 
     * @var ProductRepository
     */
    protected ProductRepository $productRepository;

    private $detrack;
    private $order;
    private Settings $settings;
    private ShipmentFactory $shipmentFactory;
    private ShipmentRepository $shipmentRepository;
    private TrackFactory $trackFactory;
    private Transaction $transaction;

    /**
     * 
     * @param Context $context
     * @param Detrack $detrack
     * @param OrderRepository $orderRepository
     * @param ProductRepository $productRepository
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param Settings $settings
     * @param ShipmentFactory $shipmentFactory
     * @param ShipmentRepository $shipmentRepository
     * @param TrackFactory $trackFactory
     * @param Transaction $transaction
     */
    public function __construct(
        Context $context,
        Detrack $detrack,
        OrderRepository $orderRepository,
        ProductRepository $productRepository,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        Settings $settings,
        ShipmentFactory $shipmentFactory,
        ShipmentRepository $shipmentRepository,
        TrackFactory $trackFactory,
        Transaction $transaction,
    ) {
        $this->detrack = $detrack;
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->settings = $settings;
        $this->shipmentFactory = $shipmentFactory;
        $this->shipmentRepository = $shipmentRepository;
        $this->trackFactory = $trackFactory;
        $this->transaction = $transaction;
        parent::__construct($context);
    }

    /**
     * @return Redirect
     */
    public function execute() {
        $resultRedirect = $this->resultRedirectFactory->create();
        $postData = $this->getRequest()->getPostValue();

        // Extract data if it's wrapped in 'data' key (from UI Component)
        $data = $postData['data'] ?? $postData;

        if (!$data || !isset($data['do'])) {
            $this->messageManager->addErrorMessage(__('Invalid data provided.'));
            return $resultRedirect->setPath('*/*/');
        }

        $order = $this->getOrderData((string) $data['order_no']);
        $data = $this->getOrderProducts($order->getAllVisibleItems(), $data);
        try {
            $excludeFields = ['form_key', 'namespace', 'detrack_id'];
            $apiPayload = array_filter(
                    $data,
                    function ($key) use ($excludeFields) {
                        return !in_array($key, $excludeFields);
                    },
                    ARRAY_FILTER_USE_KEY
            );

            $delivery = $this->detrack->addDelivery($apiPayload);

            if ($delivery && isset($delivery['status'])) {
                $this->updateOrder($order, $delivery);
                $this->createShipment($order, $delivery['tracking_no']);
                $this->messageManager->addSuccessMessage(__('Delivery updated successfully in Detrack and Order updated.'));
            }
        } catch (Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            return $resultRedirect->setPath('*/*/edit', ['detrack_id' => $data['detrack_id']]);
        }

        return $resultRedirect->setPath('*/*/');
    }

    private function getOrderData(string $incrementId) {
        $searchCriteria = $this->searchCriteriaBuilder
                ->addFilter('increment_id', $incrementId)
                ->create();

        $this->order = $this->orderRepository->getList($searchCriteria);

        if ($this->order->getTotalCount() > 0) {
            $items = $this->order->getItems();
            return reset($items);
        }

        return null;
    }

    private function getOrderProducts($items, $data) {
        $box = $this->settings->getBoxes();
        $product_total = count($items);
        foreach ($items as $item) {
            $productId = $item->getProductId();
            try {
                $product = $this->productRepository->getById($productId);
                $detrackBox = $product->getData('detrack_box');
                $boxData = $box[$detrackBox];
                $data["wt"] = (($data["wt"] ?? 0) + ((double) $product->getData('weight') * (int) $item->getData('qty_ordered'))) ?? '';
                if ($product_total == 1) {
                    $data["parcel_width"] = $boxData['width'] ?? '';
                    $data["parcel_length"] = $boxData['length'] ?? '';
                    $data["parcel_height"] = $boxData['height'] ?? '';
                }
                $data["items"][] = [
                    "sku" => $product->getData('sku') ?? '',
                    "desc" => $product->getData('name') ?? '',
                    "qty" => $item->getData('qty_ordered') ?? ''
                ];
            } catch (NoSuchEntityException $e) {
                continue;
            }
        }
        return $data;
    }

    private function updateOrder($order, $detrackData) {
        try {
            $display_status = $detrackData['display_tracking_status'] ?? 'N/A';
            $trackingNo = $detrackData['tracking_no'] ?? 'N/A';
            $trackingLink = $detrackData['tracking_link'] ?? '';

            $order->setData('detrack_status', $display_status);
            $order->setData('detrack_tracking_no', $trackingNo);
            $order->setData('detrack_sended', 1);

            $comment = __(
                    "<b>Detrack Update:</b><br/>" .
                    "Status: %1<br/>" .
                    "Tracking No: %2<br/>" .
                    "Link: <a href='%3' target='_blank'>View Tracking</a>",
                    $display_status,
                    $trackingNo,
                    $trackingLink
            );

            $order->addStatusHistoryComment($comment)
                    ->setIsVisibleOnFront(false) // Define si el cliente puede verlo en su cuenta
                    ->setIsCustomerNotified(false);

            $this->orderRepository->save($order);
            
        } catch (Exception $e) {
            $this->messageManager->addErrorMessage(__('Error updating order history: %1', $e->getMessage()));
        }
    }
    
    private function createShipment($order, $trackingNo)
    {
        if (!$order->canShip()) {
            return;
        }

        try {
            $itemsArray = [];
            foreach ($order->getAllItems() as $orderItem) {
                if (!$orderItem->getQtyToShip() || $orderItem->getIsVirtual()) {
                    continue;
                }
                $qtyToShip = $orderItem->getQtyToShip();
                $itemsArray[$orderItem->getId()] = $qtyToShip;
            }

            $shipment = $this->shipmentFactory->create($order, $itemsArray);
            if (!$shipment->getTotalQty()) {
                return;
            }

            $shipment->register();

            $track = $this->trackFactory->create();
            $track->setCarrierCode('detrack'); 
            $track->setTitle('Detrack');
            $track->setTrackNumber($trackingNo);
            $shipment->addTrack($track);

            $this->transaction->addObject($shipment)
                ->addObject($order)
                ->save();

        } catch (Exception $e) {
            throw new \Magento\Framework\Exception\LocalizedException(
                __('Error creating shipment: %1', $e->getMessage())
            );
        }
    }
}
