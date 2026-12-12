<?php
if (defined('ROOT')) {
	@include_once ROOT.'db.php';
} else {
	@include_once __DIR__.'/db.php';
}
if (!isset($port) || !$port) {
	$port = 3306;
}

class DB {
	public $link = null;
	public $db_host;
	public $db_user;
	public $db_pass;
	public $db_name;
	public $db_port;

	public function __construct($db_host, $db_user, $db_pass, $db_name, $db_port = 3306) {
		$this->db_host = $db_host;
		$this->db_user = $db_user;
		$this->db_pass = $db_pass;
		$this->db_name = $db_name;
		$this->db_port = (int)$db_port ?: 3306;
		$this->connect();
	}

	private function connect() {
		$this->link = mysqli_connect($this->db_host, $this->db_user, $this->db_pass, $this->db_name, $this->db_port);
		if (!$this->link) {
			die('数据库连接失败: '.mysqli_connect_error());
		}
		@mysqli_query($this->link, "SET NAMES 'utf8mb4'");
		@mysqli_query($this->link, "SET sql_mode = ''");
		return true;
	}

	private function checkConnection() {
		if (!mysqli_ping($this->link)) {
			$this->close();
			$this->connect();
		}
	}
	
	
	// 兼容旧版：直接执行 INSERT SQL，返回自增ID
    public function insert($sql)
    {
        $this->checkConnection();

        $result = mysqli_query($this->link, $sql);
        if ($result === false) {
            error_log('DB INSERT ERROR: ' . $this->error() . ' SQL: ' . $sql);
            return false;
        }

        return mysqli_insert_id($this->link);
    }

	public function prepare_getrow($sql, $params = []) {
		$this->checkConnection();
		$stmt = $this->prepare_query($sql, $params);
		if ($stmt === false) return false;
		$result = $stmt->get_result();
		$row = $result ? $result->fetch_assoc() : false;
		$stmt->close();
		return $row;
	}

	public function prepare_count($sql, $params = []) {
		$this->checkConnection();
		$stmt = $this->prepare_query($sql, $params);
		if ($stmt === false) return false;
		$result = $stmt->get_result();
		$count = $result ? $result->fetch_array() : [0];
		$stmt->close();
		return $count[0];
	}

	public function prepare_query($sql, $params = []) {
		$this->checkConnection();
		$stmt = $this->link->prepare($sql);
		if ($stmt === false) return false;
		if (!empty($params)) {
			$types = '';
			$bind_params = [];
			foreach ($params as $param) {
				if (is_int($param)) {
					$types .= 'i';
				} elseif (is_float($param) || is_double($param)) {
					$types .= 'd';
				} else {
					$types .= 's';
				}
				$bind_params[] = $param;
			}
			$refs = [];
			$refs[] = $types;
			foreach ($bind_params as $k => $v) {
				$refs[$k + 1] = &$bind_params[$k];
			}
			call_user_func_array([$stmt, 'bind_param'], $refs);
		}
		$stmt->execute();
		return $stmt;
	}

	public function fetch($q) {
		return mysqli_fetch_assoc($q);
	}

	public function get_row($q) {
		$this->checkConnection();
		$result = mysqli_query($this->link, $q);
		if ($result === false) return false;
		$row = mysqli_fetch_assoc($result);
		mysqli_free_result($result);
		return $row;
	}

	public function count($q) {
		$this->checkConnection();
		$result = mysqli_query($this->link, $q);
		if ($result === false) return false;
		$count = mysqli_fetch_row($result);
		mysqli_free_result($result);
		return $count[0];
	}

	public function query($q) {
		$this->checkConnection();
		return mysqli_query($this->link, $q);
	}

	public function escape($str) {
		$this->checkConnection();
		return mysqli_real_escape_string($this->link, $str);
	}

	public function affected() {
		$this->checkConnection();
		return mysqli_affected_rows($this->link);
	}

	public function error() {
		$error = mysqli_error($this->link);
		$errno = mysqli_errno($this->link);
		return 'Errno: '.$errno.' Error: '.$error;
	}

	public function close() {
		if (!$this->link) return true;
		$q = mysqli_close($this->link);
		$this->link = null;
		return $q;
	}
}
