<?php
namespace Aoropeza\DetrackShippingManager\Ui\DataProvider;

use Magento\Framework\Api\FilterBuilder;
use Magento\Framework\Api\Search\SearchCriteriaBuilder;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Element\UiComponent\DataProvider\DataProvider;
use Magento\Framework\View\Element\UiComponent\DataProvider\Reporting;
use Magento\Framework\Message\ManagerInterface as MessageManagerInterface;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Sales\Model\Order;
use Magento\Directory\Model\CountryFactory;
use Aoropeza\DetrackShippingManager\Helper\Settings;

class OrderDetrackDataProvider extends DataProvider
{
    protected $loadedData;
    protected MessageManagerInterface $messageManager;
    protected OrderCollectionFactory $orderCollectionFactory;
    protected CountryFactory $countryFactory;
    protected Settings $settings;

    /**
     * 
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param Reporting $reporting
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param RequestInterface $request
     * @param FilterBuilder $filterBuilder
     * @param MessageManagerInterface $messageManager
     * @param OrderCollectionFactory $orderCollectionFactory
     * @param CountryFactory $countryFactory
     * @param Settings $settings
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        Reporting $reporting,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        RequestInterface $request,
        FilterBuilder $filterBuilder,
        MessageManagerInterface $messageManager,
        OrderCollectionFactory $orderCollectionFactory,
        CountryFactory $countryFactory,
        Settings $settings,
        array $meta = [],
        array $data = []
    ) {
        $this->messageManager = $messageManager;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->countryFactory = $countryFactory;
        $this->settings = $settings;
        parent::__construct(
            $name,
            $primaryFieldName,
            $requestFieldName,
            $reporting,
            $searchCriteriaBuilder,
            $request,
            $filterBuilder,
            $meta,
            $data
        );
    }

    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        try {
            $collection = $this->orderCollectionFactory->create();

            foreach ($this->getSearchCriteria()->getFilterGroups() as $filterGroup) {
                foreach ($filterGroup->getFilters() as $filter) {
                    $condition = $filter->getConditionType() ?: 'eq';
                    $collection->addFieldToFilter('increment_id', [$condition => $filter->getValue()]);
                }
            }

            $configStatuses = $this->settings->getStatus(); 
            $collection->addFieldToFilter('main_table.status', ['in' => $configStatuses]);
            $collection->addFieldToFilter('main_table.shipping_method', ['like' => '%detrack%']);

            $collection->setCurPage($this->getSearchCriteria()->getCurrentPage());
            $collection->setPageSize($this->getSearchCriteria()->getPageSize());

            $filteredItems = [];
            $countryCache = [];

            foreach ($collection as $order) {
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

                $filteredItems[] = [
                    'increment_id'  => $order->getIncrementId(),
                    'detrack_id'    => 'DO' . "-" . date('Y') . date('m') . date('d') . '-' . $order->getIncrementId(),
                    'customer_name' => $shippingAddress->getName(),
                    'status'        => $order->getStatus(),
                    'delivery_date' => $order->getCreatedAt(),
                    'addres'        => $fullAddress
                ];
            }

            $this->loadedData = [
                'items' => array_values($filteredItems),
                'totalRecords' => $collection->getSize()
            ];

        } catch (\Throwable $th) {
            $this->messageManager->addErrorMessage(__($th->getMessage()));
            $this->loadedData = ['items' => [], 'totalRecords' => 0];
        }

        return $this->loadedData;
    }
}