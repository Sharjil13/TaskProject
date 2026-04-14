<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class Task3Service
{
    public function process($url)
    {
        $response = Http::get($url);
        $html = $response->body();

        libxml_use_internal_errors(true);

        $dom = new \DOMDocument();
        $dom->loadHTML($html);

        $xpath = new \DOMXPath($dom);
        $quotes = [];

        $nodes = $xpath->query('//div[@class="quote"]');
        foreach ($nodes as $node) {
            $text = $xpath->query('.//span[@class="text"]', $node)->item(0)->nodeValue;
            $author = $xpath->query('.//small[@class="author"]', $node)->item(0)->nodeValue;

            $quotes[] = compact('text', 'author');
        }
        return $quotes;
    }


    public function scrapPage($request)
    {

        if ($request->has('search')) {
            $search = filter_var($request->get('search'), FILTER_VALIDATE_INT);

            $allQuotes = [];

            for ($i = 1; $i <= $search; $i++) {
                $url = "http://quotes.toscrape.com/page/$i/";
                $allQuotes = array_merge($allQuotes, $this->process($url));
            }
            return $allQuotes;
        }
        return $this->process($url = "http://quotes.toscrape.com/");
    }
}
