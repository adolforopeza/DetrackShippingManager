<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Serialize\SerializerInterface;

class Settings extends AbstractHelper
{

    const DETRACK_CARRIER_ENABLE = 'carriers/detrack/active';
    const DETRACK_CARRIER_APIKEY = 'detrack/api/key';
    const DETRACK_CARRIER_URL_BASE = 'detrack/api_url/base';
    const DETRACK_CARRIER_URL_ALL = 'detrack/api_url/list';
    const DETRACK_CARRIER_URL_ADD = 'detrack/api_url/add';
    const DETRACK_CARRIER_URL_EDIT = 'detrack/api_url/edit';
    const DETRACK_CARRIER_URL_DELETE = 'detrack/api_url/delete';
    const DETRACK_CARRIER_URL_VIEW = 'detrack/api_url/view';
    const DETRACK_CARRIER_URL_ALL_VEHICLES = 'detrack/api_url/vehicles';
    
    const DETRACK_SETTINGS_RUN_STATUS = 'detrack/settings/status';
    const DETRACK_SETTINGS_RUN_NUM = 'detrack/settings/run_num';
    const DETRACK_SETTINGS_JOB_TYPE = 'detrack/settings/job_type';
    const DETRACK_SETTINGS_BOX = 'detrack/settings/box';
    
    /**
     * @var SerializerInterface
     */
    private SerializerInterface $serializer;

    /**
     * @param Context $context
     */
    public function __construct(
        Context $context,
        SerializerInterface $serializer,
    ) {
        parent::__construct($context);
        $this->serializer = $serializer;
    }

    public function isEnable()
    {
        return (boolean) $this->scopeConfig->getValue(self::DETRACK_CARRIER_ENABLE, ScopeInterface::SCOPE_STORE);
    }

    public function getApiKey()
    {
        return $this->scopeConfig->getValue(self::DETRACK_CARRIER_APIKEY, ScopeInterface::SCOPE_STORE);
    }

    public function getUrlBase()
    {
        return $this->scopeConfig->getValue(self::DETRACK_CARRIER_URL_BASE, ScopeInterface::SCOPE_STORE);
    }
    
    public function getUrlAllDeliveries()
    {
        return $this->getUrlBase().$this->scopeConfig->getValue(self::DETRACK_CARRIER_URL_ALL, ScopeInterface::SCOPE_STORE);
    }

    public function getUrlAddDelivery()
    {
        return $this->getUrlBase().$this->scopeConfig->getValue(self::DETRACK_CARRIER_URL_ADD, ScopeInterface::SCOPE_STORE);
    }

    public function getUrlEditDelivery()
    {
        return $this->getUrlBase().$this->scopeConfig->getValue(self::DETRACK_CARRIER_URL_EDIT, ScopeInterface::SCOPE_STORE);
    }

    public function getUrlDeleteDelivery()
    {
        return $this->getUrlBase().$this->scopeConfig->getValue(self::DETRACK_CARRIER_URL_DELETE, ScopeInterface::SCOPE_STORE);
    }

    public function getUrlViewDelivery()
    {
        return $this->getUrlBase().$this->scopeConfig->getValue(self::DETRACK_CARRIER_URL_VIEW, ScopeInterface::SCOPE_STORE);
    }
    
    public function getUrlAllVehicles()
    {
        return $this->getUrlBase().$this->scopeConfig->getValue(self::DETRACK_CARRIER_URL_ALL_VEHICLES, ScopeInterface::SCOPE_STORE);
    }
    
    public function getStatus()
    {
        $configStatuses = $this->scopeConfig->getValue(self::DETRACK_SETTINGS_RUN_STATUS, ScopeInterface::SCOPE_STORE);
        $configStatuses = $configStatuses ? explode(',', $configStatuses) : [];
        return $configStatuses;
    }
    
    public function getRunNumbers()
    {
        $options = $this->scopeConfig->getValue(self::DETRACK_SETTINGS_RUN_NUM, ScopeInterface::SCOPE_STORE);
        return $this->serializer->unserialize($options);
    }
    
    public function getJobTypes()
    {
        $options =  $this->scopeConfig->getValue(self::DETRACK_SETTINGS_JOB_TYPE, ScopeInterface::SCOPE_STORE);
        return $this->serializer->unserialize($options);
    }
    
    public function getBoxes()
    {
        $options =  $this->scopeConfig->getValue(self::DETRACK_SETTINGS_BOX, ScopeInterface::SCOPE_STORE);
        return $this->serializer->unserialize($options);
    }

}

