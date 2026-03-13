<?php

require_once "../src/CacheInterface.php";
require_once "../src/MemoryCache.php";

$cache = new MemoryCache();

$cache->set("name", "JaeHyeok", 10);

echo $cache->get("name");