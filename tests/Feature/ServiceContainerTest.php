<?php

namespace Tests\Feature;

use App\Interfaces\ScheduleInterface;
use App\Services\ScheduleService;
use Tests\TestCase;

class ServiceContainerTest extends TestCase
{
    public function test_schedule_interface_is_bound_to_schedule_service(): void
    {
        // Memastikan interface sudah terdaftar di Service Container.
        $this->assertTrue(
            app()->bound(ScheduleInterface::class)
        );

        // Memastikan Laravel memberikan implementasi yang benar.
        $service = app()->make(ScheduleInterface::class);

        $this->assertInstanceOf(
            ScheduleService::class,
            $service
        );
    }
}
