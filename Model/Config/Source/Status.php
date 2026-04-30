<?php
namespace Aoropeza\DetrackShippingManager\Model\Config\Source;

use Magento\Sales\Model\Order\Config;
use Magento\Framework\Data\OptionSourceInterface;

class Status implements OptionSourceInterface
{
    /**
     * @var Config
     */
    protected $orderConfig;

    /**
     * @param Config $orderConfig
     */
    public function __construct(
        Config $orderConfig
    ) {
        $this->orderConfig = $orderConfig;
    }

    /**
     * Get all order statuses without "Please Select"
     *
     * @return array
     */
    public function toOptionArray()
    {
        // Obtenemos los estados como un array asociativo [código => etiqueta]
        $statuses = $this->orderConfig->getStatuses();
        $options = [];

        foreach ($statuses as $code => $label) {
            $options[] = [
                'value' => $code,
                'label' => __($label)
            ];
        }

        return $options;
    }
}