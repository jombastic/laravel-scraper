<?php

namespace App\Services;

use App\Models\Quote;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpClient\HttpClient;

class QuoteScraper
{
    /**
     * Create a new class instance.
     */
    public function scrape(): int
    {
        $baseUrl = 'https://quotes.toscrape.com/';
        $url = $baseUrl;

        $browser = new HttpBrowser(HttpClient::create());
        $storedCount = 0;

        while ($url) {
            $crawler = $browser->request('GET', $url);

            $quoteHtmlElements = $crawler->filter('.quote');

            foreach ($quoteHtmlElements as $quoteHtmlElement) {
                $quoteCrawler = new Crawler($quoteHtmlElement);
                $rawText = $quoteCrawler->filter('.text')->text();
                $text = trim(str_replace(["u{201c}", "u{201d}"], '', $rawText));

                $authorHtmlElement = $quoteCrawler->filter('.author');
                $author = $authorHtmlElement->text();

                $tags = collect($quoteCrawler->filter('.tag'))->map(
                    fn($tag) => $tag->textContent
                );

                DB::transaction(function () use ($text, $author, $tags, &$storedCount) {
                    $quote = Quote::firstOrCreate(
                        ['text' => $text],
                        ['author' => $author]
                    );

                    if ($quote->wasRecentlyCreated) {
                        $storedCount++;
                    }

                    $tagKeys = $tags->map(
                        fn($tagName) => Tag::firstOrCreate(['name' => $tagName])->id
                    );

                    $quote->tags()->syncWithoutDetaching($tagKeys);
                });
            }

            $nextLink = $crawler->filter('li.next > a')->count()
                ? $crawler->filter('li.next > a')->attr('href')
                : null;

            $url = $nextLink ? $baseUrl . ltrim($nextLink, '/') : null;

            sleep(1);
        }

        return $storedCount;
    }
}
