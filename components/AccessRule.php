<?php

namespace app\components;

use app\models\User;
use yii\filters\AccessRule as BaseAccessRule;

class AccessRule extends BaseAccessRule
{
    public $role;

    public function allows($action, $user, $request): bool
    {
        if (parent::allows($action, $user, $request)) {
            if ($this->role === null) {
                return true;
            }
            if ($user->getIsGuest()) {
                return $this->role === User::ROLE_GUEST;
            }
            $identity = $user->identity;
            if ($this->role === User::ROLE_ADMIN) {
                return $identity && $identity->isAdmin();
            }
            if ($this->role === User::ROLE_USER) {
                return $identity && ($identity->isUser() || $identity->isAdmin());
            }
        }

        return false;
    }
}
