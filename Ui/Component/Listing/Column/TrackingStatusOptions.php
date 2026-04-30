<?php
namespace Aoropeza\DetrackShippingManager\Ui\Component\Listing\Column;

use Magento\Framework\Data\OptionSourceInterface;

class TrackingStatusOptions implements OptionSourceInterface
{
    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => 'in_transit',        'label' => __('In Transit')],
            ['value' => 'info_recv',         'label' => __('Info Received')],
            ['value' => 'dispatched',        'label' => __('Dispatched')],
            ['value' => 'completed',         'label' => __('Completed')],
            ['value' => 'delivered',         'label' => __('Delivered Completed')],
            ['value' => 'completed_partial', 'label' => __('Completed Partial')],
            ['value' => 'failed',            'label' => __('Failed')],
            ['value' => 'on_hold',           'label'=> __('On Hold')],
            ['value' => 'return',            'label'=> __('Return')],
            ['value' => 'out_for_delivery',  'label'=> __('Out For Delivery')],
        ];
    }
}