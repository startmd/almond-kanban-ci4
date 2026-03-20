<?php

namespace App\Controllers\Activity;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class ActivityController extends BaseController
{
    protected $activityModel;

    public function __construct()
    {
        $this->activityModel = new ActivityLogModel();
    }

    public function index()
    {
        $userId = user_id();
        $activity = $this->activityModel->getRecentActivity($userId, 50);

        return view('activity/index', [
            'title' => 'Activity Log',
            'activity' => $activity
        ]);
    }
}
