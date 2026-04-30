<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Api;

/**
 * Interface for managing Detrack deliveries via Magento REST API.
 *
 * @api
 */
interface DetrackManagementInterface
{
    /**
     * Get all deliveries from Detrack API.
     *
     * @param string|null $date Optional date to filter deliveries (YYYY-MM-DD format).
     * @return array
     */
    public function getAllDeliveries(?string $date = null): array;

    /**
     * Get a specific delivery by DO number.
     *
     * @param string $doNumber The Detrack Delivery Order number.
     * @param string|null $date Optional date (YYYY-MM-DD format).
     * @return array
     */
    public function getDelivery(string $doNumber, ?string $date = null): array;

    /**
     * Create a new delivery in Detrack.
     *
     * @param array $deliveryData Delivery information fields.
     * @return array
     */
    public function createDelivery(array $deliveryData): array;

    /**
     * Update an existing delivery in Detrack.
     *
     * @param string $doNumber The Detrack Delivery Order number.
     * @param array $fields Fields to update.
     * @return array
     */
    public function updateDelivery(string $doNumber, array $fields): array;

    /**
     * Delete a delivery from Detrack.
     *
     * @param string $doNumber The Detrack Delivery Order number.
     * @return bool
     */
    public function deleteDelivery(string $doNumber): bool;

    /**
     * Get all vehicles from Detrack API.
     *
     * @return array
     */
    public function getVehicles(): array;
}
