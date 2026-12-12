<?php
/**
 * 接单商城 · 支付服务类
 * ------------------------------------------------------------
 * 码支付 / 易支付通用：submit.php 跳转 + MD5 签名 + 异步回调验签
 * 移植自原站 shop/lib/CommonPayService.class.php，行为保持一致
 */
class CommonPayService
{
    protected $pid;
    protected $key;
    protected $notifyUrl;
    protected $returnUrl;
    protected $apiUrl;
    protected $outTradeNo;
    protected $totalFee;
    protected $orderName;
    protected $signType;

    public function __construct()
    {
        $this->signType = 'MD5';
    }

    public function setPid($pid) { $this->pid = $pid; }
    public function setKey($key) { $this->key = $key; }
    public function setNotifyUrl($notifyUrl) { $this->notifyUrl = $notifyUrl; }
    public function setReturnUrl($returnUrl) { $this->returnUrl = $returnUrl; }
    public function setApiUrl($apiUrl) { $this->apiUrl = rtrim($apiUrl, '/') . '/'; }
    public function setTotalFee($totalFee) { $this->totalFee = number_format((float)$totalFee, 2, '.', ''); }
    public function setOutTradeNo($outTradeNo) { $this->outTradeNo = $outTradeNo; }
    public function setOrderName($orderName) { $this->orderName = $orderName; }

    /**
     * 生成收银台跳转地址
     */
    public function getPayUrl($type = 'wxpay')
    {
        $params = array(
            'pid'          => $this->pid,
            'type'         => $type,
            'out_trade_no' => $this->outTradeNo,
            'notify_url'   => $this->notifyUrl,
            'return_url'   => $this->returnUrl,
            'name'         => $this->orderName,
            'money'        => $this->totalFee,
            'sign_type'    => $this->signType,
        );
        $params['sign'] = $this->generateSign($params);
        return $this->apiUrl . 'submit.php?' . http_build_query($params);
    }

    /**
     * MD5 签名：剔除 sign / sign_type / 空值，按 key 升序拼 k=v&，末尾直接接密钥
     */
    public function generateSign($params)
    {
        ksort($params);
        reset($params);
        $signstr = '';
        foreach ($params as $k => $v) {
            if ($k != 'sign' && $k != 'sign_type' && $v !== '') {
                $signstr .= $k . '=' . $v . '&';
            }
        }
        $signstr = rtrim($signstr, '&');
        $signstr .= $this->key;
        return md5($signstr);
    }

    /**
     * 校验异步回调签名
     */
    public function verifyNotify()
    {
        $data = $_GET;
        if (empty($data) && !empty($_POST)) {
            $data = $_POST;
        }
        if (empty($data) || !isset($data['sign'])) {
            return false;
        }
        $targetSign = $data['sign'];
        $mySign = $this->generateSign($data);
        return $targetSign === $mySign;
    }
}
