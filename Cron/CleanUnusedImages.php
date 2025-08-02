<?php
namespace DarshilTech\ImageCleaner\Cron;

use DarshilTech\ImageCleaner\Model\ImagesCleaner;
use DarshilTech\ImageCleaner\Helper\Data;
use Psr\Log\LoggerInterface;

class DelProdImgs
{
    /**     
     * @var ImagesCleaner
     */
    protected $cleaner;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var Data
     */
    protected $helper;

    /**
     * CleanUnusedImages constructor.
     * @param ImagesCleaner $cleaner
     * @param LoggerInterface $logger
     * @param Data $helper
     */
    public function __construct(ImagesCleaner $cleaner, LoggerInterface $logger, Data $helper)
    {
        $this->cleaner = $cleaner;
        $this->logger = $logger;
        $this->helper = $helper;
    }

    /**
     * Execute the cron job to clean unused images
     */
    public function execute()
    {
        try {
            if (!$this->helper->isModuleEnabled()) {
                return;
            }

            $deleted = $this->cleaner->clean(500);
            $this->logger->info("Cron: Deleted {$deleted} unused product images.");
        } catch (\Exception $e) {
            $this->logger->error("Cron: Image cleanup failed - " . $e->getMessage());
        }
    }
}
