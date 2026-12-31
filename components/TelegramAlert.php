<?php
namespace app\components;

use yii\base\Component;

class TelegramAlert extends Component
{
    public $botToken;
    public $chatId;

    public function sendAlert(string $message): bool
    {
        if (empty($this->botToken) || empty($this->chatId)) {
            echo 'aaa';
            return false;
        }

        $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'chat_id' => $this->chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 3,
            // Nonaktifkan verifikasi SSL khusus lingkungan localhost/lab
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            \Yii::error("Telegram cURL Error: " . $error);
            return false;
        }

        curl_close($ch);
        return $response !== false;
    }
}