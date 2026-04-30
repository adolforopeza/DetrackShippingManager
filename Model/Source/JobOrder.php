<?php

namespace Aoropeza\DetrackShippingManager\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Aoropeza\DetrackShippingManager\Helper\Settings; 

class JobOrder implements OptionSourceInterface
{
    protected $setting;

    public function __construct(Settings $setting)
    {
        $this->setting = $setting;
    }

    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        $options = [['label' => __('-- Select Vehicle --'), 'value' => '']];
        
        try {
            $options= [
                ['label' => __('-- Select Vehicle --'), 'value' => ''],
                ['label' => '1', 'value' => '1'],
                ['label' => '2', 'value' => '2'],
                ['label' => '3', 'value' => '3'],
                ['label' => '4', 'value' => '4'],
                ['label' => '5', 'value' => '5'],
                ['label' => '6', 'value' => '6'],
                ['label' => '7', 'value' => '7'],
                ['label' => '8', 'value' => '8'],
                ['label' => '9', 'value' => '9'],
                ['label' => '10', 'value' => '10'],
            ];
        } catch (\Exception $e) {
        }
        return $options;
    }
}
