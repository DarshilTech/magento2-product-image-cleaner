<?php
namespace DarshilTech\ImageCleaner\Helper;

use Magento\Framework\App\Helper\AbstractHelper;

class Data extends AbstractHelper
{
    public function isModuleEnabled(): bool
    {
        return $this->_moduleManager->isEnabled('DarshilTech_ImageCleaner');
    }
}
