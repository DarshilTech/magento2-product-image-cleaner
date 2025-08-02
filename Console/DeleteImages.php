<?php
namespace DarshilTech\ImageCleaner\Console;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputOption;
use DarshilTech\ImageCleaner\Model\ImagesCleaner;
use Magento\Framework\App\State;
/**
 * Class DeleteImages
 * @package DarshilTech\ImageCleaner\Console
 */
class DeleteImages extends Command
{

    /** @var ImagesCleaner */
    protected $cleaner;

    /** @var State */
    protected $state;

    /**
     * DeleteImages constructor.
     * @param ImagesCleaner $cleaner
     * @param State $state
     */
    public function __construct(ImagesCleaner $cleaner, State $state)
    {
        $this->cleaner = $cleaner;
        $this->state = $state;
        parent::__construct();
    }

    /**
     * Configure the command options
     */
    protected function configure()
    {
        $this->setName('catalog:images:delete:unused')
             ->setDescription('Delete Product unused images from the filesystem and database')
             ->addOption('limit', null, InputOption::VALUE_OPTIONAL, 'Number of images to delete per run', 500);
    }

    /**
     * Execute the command
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        // Set area code to adminhtml to avoid "Area code is not set" error
        $this->state->setAreaCode('adminhtml');
        $limit = (int) $input->getOption('limit');

        $deletedCount = $this->cleaner->clean($limit);
        $output->writeln("<info>Deleted {$deletedCount} unused images.</info>");

        return Command::SUCCESS;
    }
}
