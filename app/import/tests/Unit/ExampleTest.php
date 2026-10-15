<?php

namespace Tests\Unit;

use App\User;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testUserPasswordIsHiddenWhenSerialized()
    {
        $user = new User([
            'name' => 'Portfolio Reviewer',
            'email' => 'reviewer@example.test',
            'password' => 'not-a-real-password',
        ]);

        $this->assertArrayNotHasKey('password', $user->toArray());
    }

    public function testUsersAreNotAdministratorsByDefault()
    {
        $this->assertFalse((new User())->is_admin);
    }

    public function testAdminPrivilegeCannotBeMassAssigned()
    {
        $user = new User(['name' => 'Member', 'is_admin' => true]);

        $this->assertFalse($user->is_admin);

        $user->fill(['is_admin' => 1]);

        $this->assertFalse($user->is_admin);
    }
}
