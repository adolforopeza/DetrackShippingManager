<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Model\Api;

use Aoropeza\DetrackShippingManager\Api\DetrackManagementInterface;
use Aoropeza\DetrackShippingManager\Service\Detrack as DetrackService;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\LocalizedException;

/**
 * REST API implementation for Detrack delivery management.
 */
class DetrackManagement implements DetrackManagementInterface
{
    /**
     * @var DetrackService
     */
    private DetrackService $detrackService;

    /**
     * @param DetrackService $detrackService
     */
    public function __construct(
        DetrackService $detrackService
    ) {
        $this->detrackService = $detrackService;
    }

    /**
     * @inheritdoc
     */
    public function getAllDeliveries(?string $date = null): array
    {
        try {
            return $this->detrackService->getAllDeliveries($date);
        } catch (LocalizedException $e) {
            throw new LocalizedException(__($e->getMessage()));
        }
    }

    /**
     * @inheritdoc
     */
    public function getDelivery(string $doNumber, ?string $date = null): array
    {
        try {
            return $this->detrackService->getDelivery($doNumber, $date);
        } catch (LocalizedException $e) {
            throw new LocalizedException(__($e->getMessage()));
        }
    }

    /**
     * @inheritdoc
     */
    public function createDelivery(array $deliveryData): array
    {
        try {
            return $this->detrackService->addDelivery($deliveryData);
        } catch (LocalizedException $e) {
            throw new LocalizedException(__($e->getMessage()));
        }
    }

    /**
     * @inheritdoc
     */
    public function updateDelivery(string $doNumber, array $fields): array
    {
        try {
            return $this->detrackService->updateDelivery($doNumber, $fields);
        } catch (LocalizedException $e) {
            throw new LocalizedException(__($e->getMessage()));
        }
    }

    /**
     * @inheritdoc
     */
    public function deleteDelivery(string $doNumber): bool
    {
        try {
            return $this->detrackService->deleteDelivery($doNumber);
        } catch (LocalizedException $e) {
            throw new LocalizedException(__($e->getMessage()));
        }
    }

    /**
     * @inheritdoc
     */
    public function getVehicles(): array
    {
        try {
            return $this->detrackService->getVehicles();
        } catch (LocalizedException $e) {
            throw new LocalizedException(__($e->getMessage()));
        }
    }
}
