<?php
namespace Aoropeza\DetrackShippingManager\Block\Adminhtml\System\Config;

use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class Info extends Field
{
    private const DETRACK_LOGIN_URL = 'https://app.detrack.com/dashboard/#/login';
    private const DETRACK_DOCS_URL  = 'https://help.detrack.com/en/collections/3411970-detrack-v1-api-documentation';

    public function render(AbstractElement $element)
    {
        return sprintf(
            '<tr id="row_%s"><td colspan="3" style="padding:15px; background-color:#fffbcd; border:1px solid #cccccc; margin-bottom:10px;">%s</td></tr>',
            $element->getHtmlId(),
            $this->_getContentHtml()
        );
    }

    protected function _getContentHtml()
    {
        $html = '<div style="font-family:Arial,sans-serif;">';
        $html .= '<h3 style="margin:0 0 10px 0; color:#333;">Detrack Shipping Integration</h3>';
        $html .= '<p style="margin:8px 0;">';
        $html .= 'To use this module, you need an active Detrack account.';
        $html .= ' If you don\'t have one yet, you can create one here: ';
        $html .= '<a href="' . self::DETRACK_LOGIN_URL . '" target="_blank" rel="noopener noreferrer">Create an account</a>';
        $html .= '</p>';
        $html .= '<p style="margin:8px 0;">';
        $html .= 'Official API v1 Documentation: ';
        $html .= '<a href="' . self::DETRACK_DOCS_URL . '" target="_blank" rel="noopener noreferrer">Documentation</a>';
        $html .= '</p>';
        $html .= '<h4 style="margin:15px 0 8px 0; color:#333;">Required fields</h4>';
        $html .= '<p style="margin:5px 0 10px 0; font-style:italic;">Be sure to enable the following fields in your Detrack settings so that the integration works properly:</p>';
        $html .= $this->_getTableHtml();
        $html .= '</div>';

        return $html;
    }

    /**
     * Generate the table of required Detrack fields.
     */
    protected function _getTableHtml()
    {
        $tableStyle = 'border-collapse:collapse; width:100%; margin:10px 0 15px 0; font-size:13px;';
        $thStyle = 'background-color:#2c2c2c; color:#fff; padding:10px 12px; text-align:left; border:1px solid #ddd;';
        $tdStyle = 'padding:9px 12px; border:1px solid #ddd;';
        $trEvenBg = 'background-color:#f9f9f9;';
        $requiredBadgeStyle = 'color:#d32f2f; font-weight:bold;';

        $fields = [
            ['field' => 'API Key',         'description' => 'Secret API v1 key. Obtained from the Detrack administration panel.',                   'required' => 'Yes'],
            ['field' => 'Run Number',      'description' => 'Route or shift number. Used to group related deliveries for the same driver.',         'required' => 'Yes'],
            ['field' => 'Job Type',        'description' => 'Type of work (Delivery, Pickup, Installation, etc.).',                                 'required' => 'Yes'],
            ['field' => 'Vehicle',         'description' => 'ID of the vehicle assigned to the delivery.',                                          'required' => 'No'],
            ['field' => 'Driver',          'description' => 'Name or ID of the driver assigned to the job.',                                        'required' => 'Yes'],
            ['field' => 'Tracking Number', 'description' => 'Unique tracking number for each generated delivery.',                                  'required' => 'Yes'],
            ['field' => 'Customer Name',   'description' => 'Name of the customer receiving the delivery.',                                         'required' => 'Yes'],
            ['field' => 'Customer Phone',  'description' => 'Customer phone number for SMS notifications and updates.',                               'required' => 'No'],
            ['field' => 'Customer Email',  'description' => 'Customer email for sending confirmations and tracking links.',                         'required' => 'No'],
            ['field' => 'Delivery Date',   'description' => 'Scheduled delivery date.',                                                             'required' => 'Yes'],
            ['field' => 'Address',         'description' => 'Full destination address for the delivery.',                                           'required' => 'Yes'],
            ['field' => 'Box / Package',   'description' => 'Type of box or package. Must be configured in the product catalog.',                   'required' => 'No'],
        ];

        $html = '<table style="' . $tableStyle . '">';
        $html .= '<thead><tr>';
        $html .= '<th style="' . $thStyle . '">Field</th>';
        $html .= '<th style="' . $thStyle . '">Description</th>';
        $html .= '<th style="' . $thStyle . ' width:80px;">Required</th>';
        $html .= '</tr></thead><tbody>';

        foreach ($fields as $index => $row) {
            $trStyle = ($index % 2 === 0) ? $trEvenBg : '';
            $requiredStyle = $row['required'] === 'Yes' ? $requiredBadgeStyle : 'color:#666;';
            $html .= '<tr style="' . $trStyle . '">';
            $html .= '<td style="' . $tdStyle . '"><strong>' . $row['field'] . '</strong></td>';
            $html .= '<td style="' . $tdStyle . '">' . $row['description'] . '</td>';
            $html .= '<td style="' . $tdStyle . $requiredStyle . '">' . $row['required'] . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }
}
