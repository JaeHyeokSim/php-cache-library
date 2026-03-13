<?php

class MemoryCache implements CacheInterface {

	private $data = [];

	public function get($key) {

		if (!isset($this->data[$key])) {
			return null;
		}

		$item = $this->data[$key];

		if ($item["expire"] && $item["expire"] < time()) {

			unset($this->data[$key]);
			return null;
		}

		return $item["value"];
	}

	public function set($key, $value, $ttl = 0) {

		$expire = $ttl ? time() + $ttl : 0;

		$this->data[$key] = [
			"value" => $value,
			"expire" => $expire
		];
	}

    public function has($key) {

        if (!isset($this->data[$key])) {
            return false;
        }

        $item = $this->data[$key];

        if ($item["expire"] && $item["expire"] < time()) {

            unset($this->data[$key]);
            return false;
        }

        return true;
    }

	public function delete($key) {

		unset($this->data[$key]);
	}

	public function clear() {

		$this->data = [];
	}

    public function remember($key, $ttl, callable $callback) {

        $value = $this->get($key);

        if ($value !== null) {
            return $value;
        }

        $value = $callback();

        $this->set($key, $value, $ttl);

        return $value;
    }
}