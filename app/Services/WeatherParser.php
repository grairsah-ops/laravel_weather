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
    $dom = new \DomDocument();
    @$dom->loadHTML($html);

    $xpath = new \DOMXPath($dom);

    $temperatures = $xpath->query('//meta[@name="description"]');

    $temperature = $temperatures[0]->getAttribute('content');

    return $temperature;
 }
}