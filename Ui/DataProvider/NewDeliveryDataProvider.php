<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Ui\DataProvider;

use Magento\Directory\Model\CountryFactory;
use Magento\Framework\Api\Filter;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Message\ManagerInterface as MessageManagerInterface;
use Magento\Sales\Model\OrderRepository;
use Magento\Catalog\Model\ProductRepository;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Throwable;

class NewDeliveryDataProvider extends AbstractDataProvider
{
    private MessageManagerInterface $messageManager;
    private RequestInterface $request;
    private array $loadedData = [];
    protected OrderRepository $orderRepository;
    protected ProductRepository $productRepository;
    protected CountryFactory $countryFactory;
    protected SearchCriteriaBuilder $searchCriteriaBuilder;
    
    /**
     * 
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param RequestInterface $request
     * @param MessageManagerInterface $messageManager
     * @param OrderRepository $orderRepository
     * @param CountryFactory $countryFactory
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        RequestInterface $request,
        MessageManagerInterface $messageManager,
        OrderRepository $orderRepository,
        ProductRepository $productRepository,
        CountryFactory $countryFactory,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        array $meta = [],
        array $data = []
    ) {
        $this->request = $request;
        $this->messageManager = $messageManager;
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
        $this->countryFactory = $countryFactory;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * @param Filter $filter
     * @return void
     */
    public function addFilter(Filter $filter)
    {
        // No filter needed for direct API fetch by ID
    }

    /**
     * @return array
     */
    public function getData(): array
    {
        if ($this->loadedData) {
            return $this->loadedData;
        }
        $requestId = $this->request->getParam($this->getRequestFieldName());

        if (!$requestId) {
            return [];
        }
        

        try {
            
            $order = $this->getOrderData((string)$requestId);
            $products = $this->getOrderProducts($order->getAllVisibleItems());
            
            
            $do = date('Y') . date('m') . date('d') . '-' . $order->getIncrementId();
            
            $shippingAddress = $order->getShippingAddress();
            $fullAddress = '';

            if ($shippingAddress) {
                $countryId = $shippingAddress->getCountryId();
                if (!isset($countryCache[$countryId])) {
                    $countryCache[$countryId] = $this->countryFactory->create()->loadByCode($countryId)->getName();
                }

                $street = implode(', ', $shippingAddress->getStreet());
                $fullAddress = "{$street}, {$shippingAddress->getCity()}, {$shippingAddress->getRegion()}, {$shippingAddress->getPostcode()}, {$countryCache[$countryId]}";
            }
            
            $this->loadedData[$requestId] = [
                'date'            => date('Y-m-d'),
                'do'              => 'DO' . "-" . $do,
                'order_no'        => $order->getIncrementId(),
                'tracking_no'     => $do,
                'tracking_status' => '',
                'status'          => '',
                'assign_to'       => '',
                'address'         => $fullAddress,
                'instructions'    => '',
                'phone'           => $shippingAddress->getTelephone() ?? '',
                'sender_phone'    => '',
                'name'            => $shippingAddress->getFirstname() ?? '',
                'last_name'       => $shippingAddress->getLastname() ?? '',
                'addr_company'    => $shippingAddress->getCompany() ?? '',
                'notify_email'    => $order->getCustomerEmail(),
                'run_no'          => '',
                'job_type'        => '',
            ];

        } catch (Throwable $e) {
            $this->messageManager->addErrorMessage(__('Error loading delivery from Detrack.'));
            $this->loadedData[$requestId] = [];
        }

        return $this->loadedData;
    }
    
    private function getOrderData(string $incrementId) {
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter('increment_id', $incrementId)
            ->create();
        
        $result = $this->orderRepository->getList($searchCriteria);
        
        if ($result->getTotalCount() > 0) {
            $items = $result->getItems();
            return reset($items);
        }
        
        return null;
    }
    
    private function getOrderProducts($items){
        $products = [];
        foreach ($items as $item) {
            
            $productId = $item->getProductId();

            try {

                $product = $this->productRepository->getById($productId);
                $detrackBox = $product->getData('detrack_box');

                $products[] = $product;
                
            } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
                continue;
            }
        }
        
        return $products;
    }
}