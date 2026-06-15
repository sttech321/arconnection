<?php

namespace App\Exceptions;


class RepoModelNotFoundException extends \Exception
{
    public function setRepo($repo)
    {
        $this->message = "Repository [{$repo}] was not found.";

        return $this;
    }
}