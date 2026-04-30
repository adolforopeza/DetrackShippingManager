<?php
namespace Aoropeza\DetrackShippingManager\Ui\DataProvider;

use Aoropeza\DetrackShippingManager\Helper\Settings;
use Magento\Framework\Api\FilterBuilder;
use Magento\Framework\Api\Search\SearchCriteriaBuilder;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Element\UiComponent\DataProvider\DataProvider;
use Magento\Framework\View\Element\UiComponent\DataProvider\Reporting;
use Aoropeza\DetrackShippingManager\Service\Detrack;
use Magento\Framework\Message\ManagerInterface as MessageManagerInterface;

class DeliveryDataProvider extends DataProvider
{
    /**
     * Summary of loadedData
     * @var array
     */
    protected $loadedData;

    /**
     * Summary of detrack
     * @var Detrack
     */
    protected Detrack $detrack;

    /**
     * Summary of messageManager
     * @var MessageManagerInterface
     */
    protected MessageManagerInterface $messageManager;

    /**
     * 
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param Reporting $reporting
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param RequestInterface $request
     * @param FilterBuilder $filterBuilder
     * @param Detrack $detrack
     * @param MessageManagerInterface $messageManager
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
        Detrack $detrack,
        MessageManagerInterface $messageManager,
        array $meta = [],
        array $data = []
    ){
        $this->detrack = $detrack;
        $this->messageManager = $messageManager;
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
        try{
            if (isset($this->loadedData)) {
                return $this->loadedData;
            }

            $apiResponse = $this->detrack->getAllDeliveries();

            if (empty($apiResponse) || isset($apiResponse['error'])) {
                $message = isset($apiResponse['message']) ? $apiResponse['message'] : 'Could not retrieve data from Detrack API.';
                throw new \Magento\Framework\Exception\LocalizedException(
                     __($message)
                 );
            }

            $allItems = $this->getItems($apiResponse);

            $filteredItems = $allItems;
            $searchCriteria = $this->getSearchCriteria();

            foreach ($searchCriteria->getFilterGroups() as $filterGroup) {
                foreach ($filterGroup->getFilters() as $filter) {
                    $field = $filter->getField();
                    $value = $filter->getValue();
                    $condition = $filter->getConditionType();

                    $filteredItems = array_filter($filteredItems, function ($item) use ($field, $value, $condition) {
                        if ($field === 'fulltext') {
                            $searchTerm = strtolower(str_replace('%', '', $value));
                            return (
                                stripos($item['tracking_number'], $searchTerm) !== false ||
                                stripos($item['order_increment_id'], $searchTerm) !== false ||
                                stripos($item['customer_name'], $searchTerm) !== false
                            );
                        }

                        if (!isset($item[$field])) {
                            return true;
                        }

                        $itemValue = strtolower((string)$item[$field]);
                        $filterValue = strtolower(str_replace('%', '', $value));

                        switch ($condition) {
                            case 'eq':
                                return $itemValue === $filterValue;
                            case 'like':
                            default:
                                return stripos($itemValue, $filterValue) !== false;
                        }
                    });
                }
            }

            $this->loadedData = [
                'items' => array_values($filteredItems),
                'totalRecords' => count($filteredItems)
            ];

            return $this->loadedData;
        }catch (\Throwable $th){
            $this->messageManager->addErrorMessage(__($th->getMessage()));
            return [
                'items' => [],
                'totalRecords' => 0,
                'error' => true,
                'message' => $th->getMessage()
            ];
        }
    }

    private function getItems($Items){
        $allItems = [];
        $id = 1;
        foreach($Items as $item){
            $allItems[] = array(
                'detrack_id' => $item["do"],
                'order_increment_id' => $item["order_no"],
                'customer_name' => $item["name"]. " " . $item["last_name"],
                'status' => $item["status"] ,
                'tracking_status' => $item['tracking_status'],
                'vehicle'=> $item['assign_to'],
                'delivery_date' => $item["date"],
                'source' => 'API',
                'created_at' => $item["start_date"],
            );
            $id++;
        }
        return $allItems;
    }
}