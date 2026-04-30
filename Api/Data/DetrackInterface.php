<?php
namespace Aoropeza\DetrackShippingManager\Api\Data;

interface DetrackInterface
{
    const DATE = 'date';

    /**
     * @return string
     */
    public function getDate();

    /**
     * @param string $date
     * @return $this
     */
    public function setDate($date);
}