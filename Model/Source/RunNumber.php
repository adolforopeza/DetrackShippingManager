<?php

namespace Aoropeza\DetrackShippingManager\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Aoropeza\DetrackShippingManager\Helper\Settings; 

class RunNumber implements OptionSourceInterface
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
            $routes = $this->setting->getRunNumbers(); 
            foreach ($routes as $route) {
                $options[] = [
                    'label' => $route['label'],
                    'value' => $route['value']
                ];
            }
        } catch (\Exception $e) {
        }
        return $options;
    }
}
