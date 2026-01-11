<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Car, Customer, Sale, Payment, Lead, User};
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $data = [];

        // Get current month and year
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Basic stats
        $data['stats'] = [
            'total_customers' => $this->getTotalCustomers($user),
            'total_cars' => $this->getTotalCars($user),
            'total_sales_this_month' => $this->getSalesThisMonth($user),
            'total_revenue_this_month' => $this->getRevenueThisMonth($user),
            'pending_payments' => $this->getPendingPayments($user),
            'active_leads' => $this->getActiveLeads($user),
            'cars_in_stock' => $this->getCarsInStock($user),
            'overdue_follow_ups' => $this->getOverdueFollowUps($user),
        ];

        // Recent activities
        $data['recent_sales'] = $this->getRecentSales($user);
        $data['recent_customers'] = $this->getRecentCustomers($user);
        $data['pending_tasks'] = $this->getPendingTasks($user);

        // Charts data
        $data['sales_chart'] = $this->getSalesChartData($user);
        $data['revenue_chart'] = $this->getRevenueChartData($user);
        $data['top_agents'] = $this->getTopAgents($user);

        return response()->json($data);
    }

    public function stats(Request $request)
    {
        $user = auth()->user();
        
        return response()->json([
            'quick_stats' => [
                'today_sales' => $this->getTodaySales($user),
                'today_leads' => $this->getTodayLeads($user),
                'week_revenue' => $this->getWeekRevenue($user),
                'month_target_progress' => $this->getMonthTargetProgress($user),
            ]
        ]);
    }

    private function getTotalCustomers($user)
    {
        $query = Customer::query();
        if ($user->isSalesAgent()) {
            $query->where('assigned_agent_id', $user->id);
        }
        return $query->count();
    }

    private function getTotalCars($user)
    {
        return Car::count();
    }

    private function getSalesThisMonth($user)
    {
        $query = Sale::whereMonth('sale_date', now()->month)
                    ->whereYear('sale_date', now()->year)
                    ->where('status', 'completed');
        
        if ($user->isSalesAgent()) {
            $query->where('sales_agent_id', $user->id);
        }
        
        return $query->count();
    }

    private function getRevenueThisMonth($user)
    {
        $query = Sale::whereMonth('sale_date', now()->month)
                    ->whereYear('sale_date', now()->year)
                    ->where('status', 'completed');
        
        if ($user->isSalesAgent()) {
            $query->where('sales_agent_id', $user->id);
        }
        
        return $query->sum('final_price');
    }

    private function getPendingPayments($user)
    {
        $query = Payment::where('status', 'pending');
        
        if ($user->isSalesAgent()) {
            $query->whereHas('sale', function ($q) use ($user) {
                $q->where('sales_agent_id', $user->id);
            });
        }
        
        return $query->count();
    }

    private function getActiveLeads($user)
    {
        $query = Lead::whereNotIn('status', ['converted', 'lost']);
        
        if ($user->isSalesAgent()) {
            $query->where('assigned_to', $user->id);
        }
        
        return $query->count();
    }

    private function getCarsInStock($user)
    {
        return Car::where('status', 'in_stock')->count();
    }

    private function getOverdueFollowUps($user)
    {
        $query = Lead::where('next_follow_up', '<', now())
                    ->whereNotIn('status', ['converted', 'lost']);
        
        if ($user->isSalesAgent()) {
            $query->where('assigned_to', $user->id);
        }
        
        return $query->count();
    }

    private function getRecentSales($user)
    {
        $query = Sale::with(['customer', 'car', 'salesAgent'])
                    ->latest('sale_date')
                    ->take(5);
        
        if ($user->isSalesAgent()) {
            $query->where('sales_agent_id', $user->id);
        }
        
        return $query->get();
    }

    private function getRecentCustomers($user)
    {
        $query = Customer::with('assignedAgent')
                        ->latest('created_at')
                        ->take(5);
        
        if ($user->isSalesAgent()) {
            $query->where('assigned_agent_id', $user->id);
        }
        
        return $query->get();
    }

    private function getPendingTasks($user)
    {
        // Get follow-ups and pending interactions
        $followUps = Lead::where('next_follow_up', '<=', now()->addDays(3))
                        ->whereNotIn('status', ['converted', 'lost']);
        
        if ($user->isSalesAgent()) {
            $followUps->where('assigned_to', $user->id);
        }
        
        return $followUps->take(10)->get();
    }

    private function getSalesChartData($user)
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $query = Sale::whereDate('sale_date', $date)
                        ->where('status', 'completed');
            
            if ($user->isSalesAgent()) {
                $query->where('sales_agent_id', $user->id);
            }
            
            $data[] = [
                'date' => $date->format('M d'),
                'sales' => $query->count(),
                'revenue' => $query->sum('final_price')
            ];
        }
        
        return $data;
    }

    private function getRevenueChartData($user)
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $query = Sale::whereMonth('sale_date', $date->month)
                        ->whereYear('sale_date', $date->year)
                        ->where('status', 'completed');
            
            if ($user->isSalesAgent()) {
                $query->where('sales_agent_id', $user->id);
            }
            
            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => $query->sum('final_price')
            ];
        }
        
        return $data;
    }

    private function getTopAgents($user)
    {
        if ($user->isSalesAgent()) {
            return [];
        }
        
        return User::whereIn('role', ['sales_agent', 'manager'])
                  ->withCount(['sales' => function ($query) {
                      $query->whereMonth('sale_date', now()->month)
                           ->whereYear('sale_date', now()->year)
                           ->where('status', 'completed');
                  }])
                  ->withSum(['sales' => function ($query) {
                      $query->whereMonth('sale_date', now()->month)
                           ->whereYear('sale_date', now()->year)
                           ->where('status', 'completed');
                  }], 'final_price')
                  ->orderBy('sales_sum_final_price', 'desc')
                  ->take(5)
                  ->get();
    }

    private function getTodaySales($user)
    {
        $query = Sale::whereDate('sale_date', today())
                    ->where('status', 'completed');
        
        if ($user->isSalesAgent()) {
            $query->where('sales_agent_id', $user->id);
        }
        
        return $query->count();
    }

    private function getTodayLeads($user)
    {
        $query = Lead::whereDate('created_at', today());
        
        if ($user->isSalesAgent()) {
            $query->where('assigned_to', $user->id);
        }
        
        return $query->count();
    }

    private function getWeekRevenue($user)
    {
        $query = Sale::whereBetween('sale_date', [now()->startOfWeek(), now()->endOfWeek()])
                    ->where('status', 'completed');
        
        if ($user->isSalesAgent()) {
            $query->where('sales_agent_id', $user->id);
        }
        
        return $query->sum('final_price');
    }

    private function getMonthTargetProgress($user)
    {
        // Assuming a monthly target of $100,000 per agent
        $target = 100000;
        $current = $this->getRevenueThisMonth($user);
        
        return [
            'target' => $target,
            'current' => $current,
            'percentage' => $target > 0 ? ($current / $target) * 100 : 0
        ];
    }
}