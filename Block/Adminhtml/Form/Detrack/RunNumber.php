<?php

namespace Aoropeza\DetrackShippingManager\Block\Adminhtml\Form\Detrack;

use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;

class RunNumber extends AbstractFieldArray
{

    protected $_columns = array();
    protected $_addAfter = true;
    protected $_addButtonLabel;

    protected function _construct()
    {
        parent::_construct();
        $this->_addButtonLabel = __('Add');
    }

    public function renderCellTemplate($columnName)
    {
        $this->_columns[$columnName]['class'] = 'input-text';
        return '<input type="text" id="' . $this->_getCellInputElementId('<%- _id %>',$columnName) . '"' .
            ' name="' .$this->_getCellInputElementName($columnName) .
            '" value="<%- ' .$columnName .' %>" ' .
            (isset($this->_columns[$columnName]['size']) ? 'size="' .
                $this->_columns[$columnName]['size'] .
                '"' : '') .
            ' class="' .
            (isset($this->_columns[$columnName]['class'])
                ? $this->_columns[$columnName]['class']
                : 'input-text') . '"' . (isset($this->_columns[$columnName]['style']) ? ' style="' . $this->_columns[$columnName]['style'] . '"' : '') . '/>';

        return parent::renderCellTemplate($columnName);
    }

    protected function _prepareToRender() : void
    {
        $this->addColumn(
            'value',
            [
                'label' => __('Value')
            ]
        );
        $this->addColumn(
            'label',
            [
                'label'    => __('Label')
            ]
        );
        $this->_addAfter = false;
    }


    /**
     * @param DataObject $row
     *
     * @throws LocalizedException
     */
    protected function _prepareArrayRow(DataObject $row)
    {
        $row->setData('value', $row->getValue());
        $row->setData('label', $row->getLabel());
    }
}
