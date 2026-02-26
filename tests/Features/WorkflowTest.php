<?php

namespace Tests\Features;

use Tests\PublishedTestCase;

class WorkflowTest extends PublishedTestCase
{
    public function test_normal_workflow_with_default_config()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_forwarded_workflow_with_global_login_config()
    {
        config(['passport_group.global_login' => true]);
        $response = $this->get('/');
        $response->assertStatus(302);
        $response->assertRedirect(route('login'));
    }
}