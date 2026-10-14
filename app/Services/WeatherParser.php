<?php

namespace App\Services;

class WeatherParser
{
    public function getHtml($url)
    {
        $html = file_get_contents($url);

        return $html;
    }

    public function parseHtml($html)
    {
        $dom = new \DOMDocument();
        @$dom->loadHTML($html);

        $xpath = new \DOMXPath($dom);

        $temperatures = $xpath->query('//meta[@name="description"]');

        $temperature = $temperatures[0]->getAttribute('content');

        return $temperature;
    }

    public function parseCondition($html)
    {
        $dom = new \DOMDocument();
        @$dom->loadHTML($html);

        $xpath = new \DOMXPath($dom);

        $condition = $xpath->query(
            '//div[contains(@class, "current-conditions-panel")]//img[@class="weather-icon"]'
        );

        if ($condition->length === 0) {
            return null;
        }

        $alt = $condition->item(0)->getAttribute('alt');

        return preg_replace('/ weather in .+$/' , '', $alt);
    }
}
