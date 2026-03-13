<?php

class FileCache implements CacheInterface {

	private $dir;

	public function __construct($dir) {

		$this->dir = $dir;

		if (!is_dir($dir)) {
			mkdir($dir, 0777, true);
		}
	}

	private function path($key) {

		return $this->dir . "/" . md5($key);
	}

	public function get($key) {

		$file = $this->path($key);

		if (!file_exists($file)) {
			return null;
		}

		$data = json_decode(file_get_contents($file), true);

		if ($data["expire"] && $data["expire"] < time()) {

			unlink($file);
			return null;
		}

		return $data["value"];
	}

	public function set($key, $value, $ttl = 0) {

		$expire = $ttl ? time() + $ttl : 0;

		$data = [
			"value" => $value,
			"expire" => $expire
		];

		file_put_contents($this->path($key), json_encode($data));
	}

    public function has($key) {

        $file = $this->path($key);

        if (!file_exists($file)) {
            return false;
        }

        $data = json_decode(file_get_contents($file), true);

        if ($data["expire"] && $data["expire"] < time()) {

            unlink($file);
            return false;
        }

        return true;
    }

	public function delete($key) {

		$file = $this->path($key);

		if (file_exists($file)) {
			unlink($file);
		}
	}

	public function clear() {

		foreach (glob($this->dir . "/*") as $file) {
			unlink($file);
		}
	}
}