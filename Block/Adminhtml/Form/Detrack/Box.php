<?php

namespace Aoropeza\DetrackShippingManager\Block\Adminhtml\Form\Detrack;

use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;

class Box extends AbstractFieldArray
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
            'name',
            [
                'label' => __('Name')
            ]
        );
        $this->addColumn(
            'width',
            [
                'label' => __('Width')
            ]
        );
        $this->addColumn(
            'length',
            [
                'label'    => __('Length')
            ]
        );
        $this->addColumn(
            'height',
            [
                'label'    => __('Height')
            ]
        );
        $this->addColumn(
            'weight',
            [
                'label'    => __('Weight')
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
        $row->setData('name', $row->getName());
        $row->setData('width', $row->getWidth());
        $row->setData('length', $row->getLength());
        $row->setData('height', $row->getHeight());
        $row->setData('weight', $row->getWeight());
    }
}
