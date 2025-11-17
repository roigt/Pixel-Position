<?php

namespace Tests\Unit;

use App\Models\Employer;
use App\Models\Job;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JobTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_job_belongs_to_employer(): void
    {
        $employer=Employer::factory()->create();
        $job=Job::factory()->create([
            'employer_id'=>$employer->id,
        ]);

        $this->assertTrue($job->employer->is($employer));

    }

    public function test_can_have_tags(){
        $job=Job::factory()->create();
        $job->tag('Frontend');

        $this->assertCount(1,$job->tags);
    }


}
