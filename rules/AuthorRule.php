<?php

namespace app\rules;

use yii\rbac\Rule;

class AuthorRule extends Rule
{
    public $name = 'isAuthor';


    public function execute($user, $item, $params)
    {
        return isset($params['article']) ? $params['article']->author_id == $user : false;
    }
}