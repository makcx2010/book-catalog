<?php

declare(strict_types=1);

namespace app\commands;

use app\models\User;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Exception;

class UserController extends Controller
{
    /**
     * @throws Exception
     * @throws \JsonException
     */
    public function actionCreate(string $username = 'demo', string $password = 'demo123'): int
    {
        $user = User::findByUsername($username) ?? new User(['username' => $username]);
        $isNew = $user->isNewRecord;
        $user->setPassword($password);

        if (!$user->save()) {
            $this->stderr(json_encode($user->getFirstErrors(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) . "\n");

            return ExitCode::DATAERR;
        }

        $this->stdout('User ' . $username . ($isNew ? ' created' : ' updated') . ".\n");

        return ExitCode::OK;
    }
}
