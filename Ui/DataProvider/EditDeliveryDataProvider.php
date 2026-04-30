<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Ui\DataProvider;

use Aoropeza\DetrackShippingManager\Service\Detrack;
use Exception;
use Magento\Framework\Api\Filter;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface as MessageManagerInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class EditDeliveryDataProvider extends AbstractDataProvider
{
    private Detrack $detrack;
    private MessageManagerInterface $messageManager;
    private RequestInterface $request;
    private array $loadedData = [];

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param RequestInterface $request
     * @param Detrack $detrack
     * @param MessageManagerInterface $messageManager
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        RequestInterface $request,
        Detrack $detrack,
        MessageManagerInterface $messageManager,
        array $meta = [],
        array $data = []
    ) {
        $this->request        = $request;
        $this->detrack        = $detrack;
        $this->messageManager = $messageManager;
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

        $doNumber = $this->request->getParam($this->getRequestFieldName());

        if (!$doNumber) {
            return [];
        }

        try {
            $delivery = $this->detrack->getDelivery((string)$doNumber);
            if (empty($delivery) ) {
                throw new LocalizedException(__('Detrack API error (%1): %2', 500, "Internal Error"));
            }
            
            $this->loadedData[$doNumber] = [
                'date'               => $delivery['date'] ?? '',
                'do'                 => $delivery['do'] ?? $doNumber,
                'order_no'           => $delivery['order_no'] ?? '',
                'tracking_status'    => $delivery['tracking_status'] ?? '',
                'status'             => $delivery['status'] ?? '',
                'assign_to'          => $delivery['assign_to'] ?? '',
                'address'            => $delivery['address'] ?? '',
                'instructions'       => $delivery['instructions'] ?? '',
                'phone'              => $delivery['phone'] ?? '',
                'sender_phone'       => $delivery['sender_phone'] ?? '',
                'name'              =>  $delivery['name'] ?? '',
                'last_name'         =>  $delivery['last_name'] ?? '',
                'addr_company'      =>  $delivery['addr_company'] ?? '',
                'notify_email'      =>  $delivery['notify_email'] ?? '',
                'run_no'            =>  $delivery['run_no'] ?? '',
                'tracking_no'       =>  $delivery['tracking_no'] ?? '',
                'job_type'          =>  $delivery['job_type'] ?? '',
            ];

        } catch (\Throwable $e) {
            
            $this->messageManager->addErrorMessage(__('Error loading delivery from Detrack.'));
            $this->loadedData[$doNumber] = [];
        }

        return $this->loadedData;
    }
}