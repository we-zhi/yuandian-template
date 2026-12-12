<?php
// 开启输出缓冲
ob_start();

// 设置错误处理
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// 添加错误处理函数
function handleError($errno, $errstr, $errfile, $errline) {
    $error = "PHP Error [$errno]: $errstr in $errfile on line $errline";
    error_log($error);
    
    // 清除输出缓冲
    if (ob_get_level()) {
        ob_clean();
    }
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['code' => -1, 'msg' => '服务器内部错误', 'data' => null], JSON_UNESCAPED_UNICODE);
    exit;
}

set_error_handler('handleError');

// 添加异常处理
function handleException($exception) {
    $error = "Uncaught exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine();
    error_log($error);
    
    // 清除输出缓冲
    if (ob_get_level()) {
        ob_clean();
    }
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['code' => -1, 'msg' => '服务器内部错误', 'data' => null], JSON_UNESCAPED_UNICODE);
    exit;
}

set_exception_handler('handleException');

// 引入数据库配置
try {
    // 先包含db.php获取数据库配置
    require_once '../confing/db.php';
    
    // 创建自定义的DB类，避免在构造函数中die()
    class SafeDB {
        public $link = null;
        public $db_host;
        public $db_user;
        public $db_pass;
        public $db_name;
        public $db_port;
        public $connection_error = null;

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
                $this->connection_error = mysqli_connect_error();
                return false;
            }
            @mysqli_query($this->link, "SET NAMES 'utf8mb4'");
            @mysqli_query($this->link, "SET sql_mode = ''");
            return true;
        }

        private function checkConnection() {
            if (!$this->link || !mysqli_ping($this->link)) {
                $this->close();
                $this->connect();
            }
        }

        public function query($q) {
            if (!$this->link) return false;
            $this->checkConnection();
            return mysqli_query($this->link, $q);
        }

        public function fetch($q) {
            return mysqli_fetch_assoc($q);
        }

        public function count($q) {
            if (!$this->link) return false;
            $this->checkConnection();
            $result = mysqli_query($this->link, $q);
            if ($result === false) return false;
            $count = mysqli_fetch_row($result);
            mysqli_free_result($result);
            return $count[0];
        }
        
        public function num_rows($result) {
            if (!$result) return 0;
            return mysqli_num_rows($result);
        }

        public function error() {
            if (!$this->link) return 'No connection';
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
    
    // 创建DB实例
    $DB = new SafeDB($host, $user, $pwd, $dbname, $port);
    
    // 检查连接是否成功
    if (!$DB->link) {
        throw new Exception('数据库连接失败: ' . $DB->connection_error);
    }
    
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['code' => -1, 'msg' => '数据库连接失败: ' . $e->getMessage(), 'data' => null], JSON_UNESCAPED_UNICODE);
    exit;
}

$req = $_REQUEST;
$act = $req['act'];

debugLog("API called with act: " . ($act ?? 'null'));

// 检查必要的参数
if (!isset($act)) {
    debugLog("Missing act parameter");
    jsonShow(-1, '缺少必要参数');
}

// 检查数据库连接
if (!isset($DB) || !$DB) {
    debugLog("Database connection failed");
    jsonShow(-1, '数据库连接失败');
}

debugLog("Database connection OK");

// 从数据库读取配置
function getConfigFromDB() {
    global $DB;
    $config = [];
    try {
        debugLog("Checking if table qingka_get_config exists");
        // 首先检查表是否存在
        $checkTable = $DB->query("SHOW TABLES LIKE 'qingka_get_config'");
        if (!$checkTable || $DB->num_rows($checkTable) == 0) {
            debugLog("Table qingka_get_config does not exist");
            error_log("Table qingka_get_config does not exist");
            return $config; // 返回空配置
        }
        
        debugLog("Table exists, querying data");
        $sql = "SELECT platform_name, platform_url, platform_token, platform_uid, platform_key FROM qingka_get_config ORDER BY id ASC";
        $result = $DB->query($sql);
        if ($result) {
            $count = 0;
            while ($row = $DB->fetch($result)) {
                $config[$row['platform_name']] = [
                    'url' => $row['platform_url'],
                    'token' => $row['platform_token'],
                    'uid' => $row['platform_uid'],
                    'key' => $row['platform_key']
                ];
                $count++;
            }
            debugLog("Loaded $count platform configurations");
        } else {
            debugLog("Query failed: " . $DB->error());
        }
    } catch (Exception $e) {
        // 如果表不存在或查询失败，返回空配置
        debugLog("Exception in getConfigFromDB: " . $e->getMessage());
        error_log("Database query failed: " . $e->getMessage());
    }
    return $config;
}

// 获取配置
$config = getConfigFromDB();

//课程名称（替换课程名称）
$kcname_pairs = [];
//订单类型（替换平台名称）
$ptname_pairs = [];



// 获取配置
$config = getConfigFromDB();
debugLog("Loaded " . count($config) . " platform configurations");

//课程名称（替换课程名称）
$kcname_pairs = [];
//订单类型（替换平台名称）
$ptname_pairs = [];

// 处理请求
debugLog("Processing request for act: $act");
switch ($act) {
    case 'test':
        debugLog("Test endpoint called");
        jsonShow(1, 'API正常工作', ['timestamp' => time(), 'config_count' => count($config)]);
        break;
        
    case 'jindu':
        debugLog("Jindu endpoint called");
        // 检查配置是否为空
        if (empty($config)) {
            jsonShow(-1, '暂无可用平台配置，请联系管理员');
        }
        
        // 检查账号参数
        if (!isset($req['account']) || empty($req['account'])) {
            jsonShow(-1, '请输入账号');
        }
        
        // 并行请求
        $responses = [];
        $errors = []; 
        foreach ($config as $key => $settings) {
            $array = [
                'token' => $settings['token'],
                'uid' => $settings['uid'],
                'key' => $settings['key'],
                'user' => $req['account'],
                'username' => $req['account'],
                'account' => $req['account']
            ];
            $url = $settings['url'] . '/api.php?act=chadan';   
            $response = get_url($url, $array);
            if (!$response['success']) {
                $errorMsg = '';
                if ($response['error']['type'] === 'CURL_ERROR') {
                    switch($response['error']['code']) {
                        case CURLE_OPERATION_TIMEDOUT:
                            $errorMsg = '连接超时';
                            break;
                        case CURLE_COULDNT_CONNECT:
                            $errorMsg = '无法连接';
                            break;
                        default:
                            $errorMsg = '网络错误';
                    }
                } else if ($response['error']['type'] === 'HTTP_ERROR') {
                    switch($response['error']['code']) {
                        case 404:
                            $errorMsg = '接口不存在';
                            break;
                        case 500:
                            $errorMsg = '服务器错误';
                            break;
                        default:
                            $errorMsg = 'HTTP错误' . $response['error']['code'];
                    }
                }
                $errors[] = $key . '(' . $errorMsg . ')';
                continue;
            }
            
            $responses[$key] = $response['data'];
        }
        // 初始化结果数组
        $mergedData = [];
        // 处理每个响应数据
        foreach ($responses as $key => $response) {
            $data = json_decode($response, true)['data'] ?? [];
            foreach ($data as $item) {
                $ptname = $item['ptname'];
                $kcname = $item['kcname'];
                // 替换ptname中的指定字符串
                if (!empty($ptname_pairs)) {
                    foreach ($ptname_pairs as $search) {
                        if (strpos($ptname, $search) !== false) {
                            $ptname = str_replace($search, '', $ptname);
                        }
                    }
                }
                // 替换kcname中的指定字符串
                if (!empty($kcname_pairs)) {
                    foreach ($kcname_pairs as $search) {
                        if (strpos($kcname, $search) !== false) {
                            $kcname = str_replace($search, '', $kcname);
                        }
                    }
                }
                $item["kcname"]=$kcname;
                $item["ptname"]=$ptname;
                $item['type'] = $key; 
                $mergedData[] = $item;
            }
        }
        if (empty($mergedData)) {
            jsonShow(-1, '无课程信息联系站长');
        }
        // 合并数组
        $result = array_map(function ($item) {
            return [
                'type' => $item['type'],
                'id' => $item['id'],
                'kcname' => $item['kcname'],
                'name' => $item['name'],
                'addtime' => $item['addtime'],
                'process' => $item['process'],
                'ptname' => $item['ptname'],
                'remarks' => $item['remarks'],
                'school' => $item['school'],
                'status' => $item['status'],
                'account' => $item['user'],
                'courseStartTime' => $item['courseStartTime'],
                'courseEndTime' => $item['courseEndTime'],
                'examStartTime' => $item['examStartTime'],
                'examEndTime' => $item['examEndTime']
            ];
        }, $mergedData);
        
        // 根据 status 排序，'已完成' 放在后面
        usort($result, function ($a, $b) {
            if ($a['status'] === '已完成' && $b['status'] !== '已完成') {
                return 1; 
            } elseif ($a['status'] !== '已完成' && $b['status'] === '已完成') {
                return -1;
            } else {
                return 0;
            }
        });

        $returnCode = empty($errors) ? 1 : 2;
        $message = empty($errors) ? '查询成功' : '部分平台查询失败：' . implode(',', $errors);
        
        jsonShow($returnCode, $message, $result);

    case 'budan':
        $type = $req['type'];
        if (!isset($config[$type])) {
            jsonShow(-1, '补刷失败~联系一下客服吧');
        }
        $array = [
            'token' => $config[$type]['token'],
            'uid' => $config[$type]['uid'],
            'key' => $config[$type]['key'],
            'id' => $req['id']
        ];
        $url = $config[$type]['url'] . '/api.php?act=budan';
        $res = get_url($url, ['post' => $array]);
        jsonShow(0, '补刷成功');

    case 'up':
        $type = $req['type'];
        if (!isset($config[$type])) {
            jsonShow(-1, '同步失败~联系一下客服吧');
        }
        $array = [
            'token' => $config[$type]['token'],
            'uid' => $config[$type]['uid'],
            'key' => $config[$type]['key'],
            'id' => $req['id'],
            "oid" => $req['id'],
        ];
        $url = $config[$type]['url'] . '/api.php?act=up';
        $res = get_url($url, ['post' => $array]);
        jsonShow(0, '更新成功');
        break;
        
    default:
        jsonShow(-1, '未知的操作类型');
        break;
}


// 工具函数
function jsonShow($code, $msg, $data = null)
{
    // 清除任何之前的输出
    if (ob_get_level()) {
        ob_clean();
    }
    
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate');
    
    $response = ['code' => $code, 'msg' => $msg, 'data' => $data];
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// 调试函数
function debugLog($message) {
    error_log("[DEBUG] " . $message);
}




function get_url($url, $post = false, $cookie = false, $header = false)
{
	$ch = curl_init();
	if ($header) {
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
	} else {
		curl_setopt($ch, CURLOPT_HEADER, 0);
	}
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/67.0.3396.62 Safari/537.36");
	
	// 设置超时时间
	curl_setopt($ch, CURLOPT_TIMEOUT, 5);        // 总超时时间
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3); // 连接超时时间
	
	if ($post) {
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
	}
	if ($cookie) {
		curl_setopt($ch, CURLOPT_COOKIE, $cookie);
	}
	
	// 获取HTTP状态码
	curl_setopt($ch, CURLOPT_NOBODY, false);
	
	$result = curl_exec($ch);
	$error = null;
	
	if ($result === false) {
		$error = [
			'type' => 'CURL_ERROR',
			'code' => curl_errno($ch),
			'message' => curl_error($ch)
		];
	} else {
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		if ($httpCode >= 400) {
			$error = [
				'type' => 'HTTP_ERROR',
				'code' => $httpCode,
				'message' => 'HTTP请求失败'
			];
		}
	}
	
	curl_close($ch);
	
	return [
		'success' => $error === null,
		'data' => $result,
		'error' => $error
	];
}

