<?php
declare(strict_types=1);

namespace Aoropeza\DetrackShippingManager\Service;

use Aoropeza\DetrackShippingManager\Helper\Settings;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\HTTP\Client\Curl;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\TestFramework\Eav\Model\Attribute\DataProvider\Date;
use Psr\Log\LoggerInterface;
use \Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use DateTime;

/**
 * Detrack API v1 service layer.
 *
 * Wraps all HTTP communication with the Detrack REST-like API (v1).
 * All endpoints use POST with a JSON body; authentication is done
 * via the X-API-KEY header configured in Stores → Configuration.
 *
 * @see https://www.detrack.com/api-documentation/
 */
class Detrack
{
    private const API_STATUS_OK    = 'ok';


    /**
     * @var Curl
     */
    private Curl $curl;

    /**
     * @var SerializerInterface
     */
    private SerializerInterface $serializer;

    /**
     * @var Settings
     */
    private Settings $settings;

    /**
     * @var LoggerInterface
     */
    private LoggerInterface $logger;

    /**
     * Summary of _timezoneInterface
     * @var TimezoneInterface
     */
    private TimezoneInterface $_timezoneInterface;

    /**
     * @param Curl                $curl
     * @param SerializerInterface $serializer
     * @param Settings            $settings
     * @param LoggerInterface     $logger
     */
    public function __construct(
        Curl $curl,
        SerializerInterface $serializer,
        Settings $settings,
        LoggerInterface $logger,
        TimezoneInterface $timezoneInterface
    ) {
        $this->curl       = $curl;
        $this->serializer = $serializer;
        $this->settings   = $settings;
        $this->logger     = $logger;
        $this->_timezoneInterface = $timezoneInterface;
    }

    public function getAllDeliveries(?string $date = null): array
    {
        $payload = ['date' => $this->getStoreTime($date)];
        return $this->doRequest($this->settings->getUrlAllDeliveries(), $payload);
    }

    public function getDelivery(string $doNumber, $date = null): array
    {
        $payload  = ['do' => $doNumber, 'date' => $this->getStoreTime($date)];
        $response = $this->doRequest($this->settings->getUrlViewDelivery(), $payload);
        return $response[0]["delivery"] ?? [];
    }

    public function updateDelivery(array $fields): array
    {
        $fields['date'] = $this->getStoreTime($fields['date']);
        $response = $this->doRequest($this->settings->getUrlEditDelivery(), $fields);
        return $response[0] ?? [];
    }
    
    public function addDelivery(array $fields): array
    {
        $response = $this->doRequest($this->settings->getUrlAddDelivery(), $fields);
        if(isset($response[0]['status']) && $response[0]['status'] == 'ok'){
            $response = $this->getDelivery($fields["do"], $fields['date']);
        }
        return $response ?? [];
    }

    public function deleteDelivery(string $doNumber): bool
    {
        $payload = ['do' => $doNumber];
        $this->doRequest($this->settings->getUrlDeleteDelivery(), $payload);
        return true;
    }
    
    public function getVehicles(): array
    {
        $response = $this->doRequest($this->settings->getUrlAllVehicles(), []);
        return $response ?? [];
    }

    private function doRequest(string $endpoint, array $payload): array
    {
        try {
            $this->curl->setHeaders($this->buildHeaders());
            
            $this->curl->post($endpoint, $this->serializer->serialize($payload));

            $body = $this->curl->getBody();
            return $this->parseResponse($this->serializer->unserialize($body));

        } catch (LocalizedException $e) {
            throw $e;
        } catch (\Throwable $e) {
            $this->logger->error(
                sprintf('[Detrack] Request to "%s" failed: %s', $endpoint, $e->getMessage()),
                ['exception' => $e]
            );

            throw new LocalizedException(
                __('An error occurred while communicating with the Detrack API. Please check the logs for details.'),
                $e
            );
        }
    }

    private function buildHeaders(): array
    {
        return [
            'X-API-KEY'    => $this->settings->getApiKey(),
            'Content-Type' => 'application/json',
        ];
    }

    private function parseResponse($decoded): array
    {
        if (!is_array($decoded) || !isset($decoded['info'])) {
            throw new LocalizedException(
                __('Received an unexpected response from the Detrack API.')
            );
        }

        if ($decoded['info']['status'] !== self::API_STATUS_OK) {
            $code    = (int)($decoded['info']['error']['code']    ?? 0);
            $message = (string)($decoded['info']['error']['message'] ?? 'Unknown error');

            $this->logger->warning(
                sprintf('[Detrack] API error %d: %s', $code, $message)
            );

            throw new LocalizedException(
                __('Detrack API error (%1): %2', $code, $message)
            );
        }
        return $decoded['deliveries'] ?? $decoded['results'] ?? $decoded['vehicles'];
    }

    public function getStoreTime($date = null) {
        if ($date === null) {
            return $this->_timezoneInterface->date()->format('Y-m-d');
        }
        $date = new DateTime($date);
        return $date->format('Y-m-d');
    }
}
