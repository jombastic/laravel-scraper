<?php

namespace App\Console\Commands;

use App\Services\QuoteScraper;
use Illuminate\Console\Command;

class ScrapeQuotes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scrape:quotes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scrape quotes and store them in the database';

    /**
     * Execute the console command.
     */
    public function handle(QuoteScraper $scraper)
    {
        $count = $scraper->scrape();

        $this->info("Scraping completed. New quotes stored: {$count}");
    }
}
