<?php

interface CacheInterface {

	public function get($key);

	public function set($key, $value, $ttl = 0);

	public function has($key);

	public function delete($key);

	public function clear();
}