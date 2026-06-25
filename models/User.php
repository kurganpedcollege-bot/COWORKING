<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property string $auth_key
 * @property string|null $access_token
 * @property string $role
 * @property int $created_at
 * @property int $updated_at
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const ROLE_GUEST = 'guest';
    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';

    public static function tableName(): string
    {
        return '{{%users}}';
    }

    public function behaviors(): array
    {
        return [TimestampBehavior::class];
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $scenarios['profile'] = ['username', 'email'];

        return $scenarios;
    }

    public function rules(): array
    {
        return [
            [['username', 'email'], 'required'],
            ['role', 'required', 'when' => function ($model) {
                return $model->scenario !== 'profile';
            }],
            [['username', 'email'], 'string', 'max' => 255],
            [
                'username',
                'unique',
                'filter' => function ($query) {
                    if (!$this->isNewRecord) {
                        $query->andWhere(['<>', 'id', (int) $this->id]);
                    }
                },
            ],
            [
                'email',
                'unique',
                'filter' => function ($query) {
                    if (!$this->isNewRecord) {
                        $query->andWhere(['<>', 'id', (int) $this->id]);
                    }
                },
            ],
            ['email', 'email'],
            ['role', 'in', 'range' => [self::ROLE_USER, self::ROLE_ADMIN]],
            ['password_hash', 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'username' => 'Имя пользователя',
            'email' => 'Email',
            'role' => 'Роль',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлён',
        ];
    }

    public static function roleLabels(): array
    {
        return [
            self::ROLE_GUEST => 'Гость',
            self::ROLE_USER => 'Пользователь',
            self::ROLE_ADMIN => 'Администратор',
        ];
    }

    public function getRoleLabel(): string
    {
        return self::roleLabels()[$this->role] ?? $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'role' => [self::ROLE_USER, self::ROLE_ADMIN]]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public static function findByUsername(string $username): ?self
    {
        return static::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey(): string
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->auth_key === $authKey;
    }

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function getBookings()
    {
        return $this->hasMany(Booking::class, ['user_id' => 'id']);
    }
}
