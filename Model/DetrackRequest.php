<?php
namespace Aoropeza\DetrackShippingManager\Model;

use Magento\Framework\DataObject;
use Aoropeza\DetrackShippingManager\Api\Data\DetrackInterface;

class DetrackRequest extends DataObject implements DetrackInterface
{
    public function getDate()
    {
        return $this->_getData(self::DATE);
    }

    public function setDate($date)
    {
        return $this->setData(self::DATE, $date);
    }

    
}