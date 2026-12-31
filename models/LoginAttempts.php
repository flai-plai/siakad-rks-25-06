<?php
namespace app\models;

use yii\db\ActiveRecord;

class LoginAttempts extends ActiveRecord
{
    public static function tableName()
    {
        return 'login_attempts';
    }

    /**
     * Menghitung jumlah gagal login dalam X menit terakhir
     */
    public static function countRecentFailures(string $username, string $ip, int $minutes = 10): int
    {
        $since = date('Y-m-d H:i:s', strtotime("-{$minutes} minutes"));

        return (int) self::find()
            ->where(['username' => $username, 'ip_address' => $ip])
            ->andWhere(['>=', 'attempted_at', $since])
            ->count();
    }
}