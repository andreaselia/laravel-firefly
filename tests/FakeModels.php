<?php

namespace Firefly\Test;

use Firefly\Test\Fixtures\Discussion;
use Firefly\Test\Fixtures\Group;
use Firefly\Test\Fixtures\Post;
use Firefly\Test\Fixtures\User;

trait FakeModels
{
    /**
     * @var User
     */
    public $user;

    /**
     * @var Group
     */
    public $group;

    /**
     * @var Discussion
     */
    public $discussion;

    /**
     * @var Post
     */
    public $post;

    /**
     * Retrieve the test user.
     *
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * Retrieve the test group.
     *
     * @return Group
     */
    public function getGroup()
    {
        return $this->group;
    }

    /**
     * Retrieve the test $this->discussion.
     *
     * @return Discussion
     */
    public function getDiscussion()
    {
        return $this->discussion;
    }

    /**
     * Retrieve the test post.
     *
     * @return Post
     */
    public function getPost()
    {
        return $this->post;
    }
}
