<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;
use yii\base\Security;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 */
class LoginForm extends Model
{
    public string $username = '';
    public string $password = '';
    public bool $rememberMe = true;
    private User|null $_user = null;
    private bool $_userLoaded = false;
    public function __construct(private readonly Security $security, $config = [])
    {
        parent::__construct($config);
    }

    /**
     * @return array the validation rules.
     */
    public function rules(): array
    {
        return [
            // username and password are both required
            [['username', 'password'], 'required'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword(string $attribute, array|null $params): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$this->security->validatePassword($this->password, $user->passwordHash)) {
                $this->addError($attribute, 'Incorrect username or password.');
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function login(): bool
    {
        if ($this->validate()) {
            LoginAttempts::deleteAll([
                'username' => $this->username,
                'ip_address' => Yii::$app->request->userIP,
            ]);

            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }

        // Login gagal: catat dan cek threshold
        $this->handleFailedLogin();
        return false;
    }

    protected function handleFailedLogin()
    {
        $ip = Yii::$app->request->userIP;
        $userAgent = Yii::$app->request->userAgent;

        $attempt = new LoginAttempts();
        $attempt->username = $this->username;
        $attempt->ip_address = $ip;
        $attempt->user_agent = substr((string)$userAgent, 0, 255);
        $attempt->save(false);

        $recentCount = LoginAttempts::countRecentFailures($this->username, $ip, 10);

        // Kirim alert tepat saat menyentuh percobaan ke-5
        if ($recentCount === 2) {
            $msg = "🚨 *IDS ALERT: Brute Force Detected*\n"
                . "• Username: `{$this->username}`\n"
                . "• IP Address: `{$ip}`\n"
                . "• User-Agent: `{$attempt->user_agent}`\n"
                . "• Percobaan gagal: *{$recentCount}x* (dalam 10 menit)";

            Yii::$app->telegramAlert->sendAlert($msg);
        }
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    public function getUser(): User|null
    {
        if (!$this->_userLoaded) {
            $this->_user = User::findByUsername($this->username);
            $this->_userLoaded = true;
        }

        return $this->_user;
    }
}