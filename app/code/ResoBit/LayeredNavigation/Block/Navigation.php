<?php
namespace ResoBit\LayeredNavigation\Block;

use Magento\LayeredNavigation\Block\Navigation as MagentoNavigation;

class Navigation extends MagentoNavigation
{
    public function getLayeredHtml()
    {
        return $this->getChildHtml('layer_filters');
    }

    public function getClearUrl()
    {
        return $this->getUrl('*/*/*', ['_current' => true, '_use_rewrite' => true, '_query' => ['_reset' => 1]]);
    }

    public function getAjaxUrl()
    {
        return $this->getUrl('resobit_layered/ajax/filter');
    }
}
