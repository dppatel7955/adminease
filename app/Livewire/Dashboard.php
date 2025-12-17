<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\User;
use Illuminate\Support\Facades\DB;

#[Layout('livewire.layout.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.dashboard', [
            'totalUsers'   => User::count(),
            'activeUsers'  => User::where('status', 'active')->count(),
            'inactiveUsers'=> User::where('status', 'inactive')->count(),

            // Example placeholders (replace later with real tables)
            'totalSales'   => 45000,
            'totalOrders'  => 78,

            // Latest users (indexed, very fast)
            'recentUsers'  => User::latest()
                                ->select('id','name','email','status','created_at')
                                ->limit(5)
                                ->get(),
        ]);
    }
}
