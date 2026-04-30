<?php

namespace Aoropeza\DetrackShippingManager\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Aoropeza\DetrackShippingManager\Service\Detrack; 

class Vehicles implements OptionSourceInterface
{
    protected $detrack;

    public function __construct(Detrack $detrack)
    {
        $this->detrack = $detrack;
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
            
            $vehicles = $this->detrack->getVehicles(); 
            
            foreach ($vehicles as $vehicle) {
                $options[] = [
                    'label' => $vehicle['name'],
                    'value' => $vehicle['name']
                ];
            }
        } catch (\Exception $e) {
        }
        return $options;
    }
}
