<?php

namespace App\Services\Dashboard;


use Illuminate\Support\Facades\Auth;



class DashboardService
{


    protected $widgetService;



    public function __construct(
        DashboardWidgetService $widgetService
    )
    {

        $this->widgetService = $widgetService;

    }





    /**
     * Get Dashboard Data
     */
    public function getDashboardData()
    {
        $user = Auth::user();
        return [
            'user'=>$user,
            'role'=>$this->getUserRole($user),
            'widgets' => $this->widgetService->getWidgets(),
        ];
    }





    private function getUserRole($user)
    {

        if(!$user)
        {
            return [];
        }

        // dd('Dashboard', $user->roles());
        return $user->roles()
            ->pluck('role_name')
            ->toArray();

    }



}