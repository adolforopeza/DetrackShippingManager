<?php

declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Model\Product\Attribute\Source;

use Aoropeza\DetrackShippingManager\Helper\Settings;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;


class DetrackBox extends AbstractSource {

    /**
     * 
     * @var Settings
     */
    private Settings $setting;
            
    public function __construct(
        Settings $setting
    ) {
        $this->setting = $setting;
    }

    /**
     * getAllOptions
     *
     * @return array
     */
    public function getAllOptions(): array {
        $boxes = $this->setting->getBoxes();
        $this->_options[] = ['label' => __('-- Select Box --'), 'value' => ''];
        if(!empty($boxes)){
            foreach ($boxes as $key => $box){
                $this->_options[] = ['value' => $key, 'label' => __($box['name']) . ' (max weight ' . $box['weight'] . ')'];
            }
        }
        return $this->_options;
    }
}
