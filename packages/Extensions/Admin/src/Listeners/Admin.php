<?php

namespace Extensions\Admin\Listeners;

class Admin
{
    /**
     * Send mail on updating password.
     *
     * @param  \Extensions\User\Models\Admin  $admin
     * @return void
     */
    public function afterPasswordUpdated($admin) {}
}
