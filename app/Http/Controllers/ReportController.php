<?php

namespace App\Http\Controllers;

use App\Http\Controllers\BackOffice\BaseModuleController;
use Illuminate\Http\Request;
use App\Modules\Event\Models\Event;
use App\Modules\Order\Models\Order;
use App\Modules\Customer\Models\Customer;
use App\Modules\InventoryItem\Models\InventoryItem;
use App\Modules\OrderReturn\Models\OrderReturn;
use App\Modules\Payment\Models\Payment;

class ReportController extends BaseModuleController
{
    protected string $pathInitialize = 'reports';

    protected $eventModel;
    protected $orderModel;
    protected $customerModel;
    protected $inventoryItemModel;

    public function __construct()
    {
        $this->eventModel = new Event();
        $this->orderModel = new Order();
        $this->customerModel = new Customer();
        $this->inventoryItemModel = new InventoryItem();

        // Initialize common module variables automatically
        $this->autoInit();
    }

    /**
     * Reports dashboard.
     */
    public function index()
    {
        $stats = [
            'total_events' => $this->eventModel->count(),
            'total_orders' => $this->orderModel->count(),
            'total_customers' => $this->customerModel->count(),
            'total_payments' => $this->customerModel->count(),
        ];

        return view(strtolower($this->pathInitialize.'.index'), $this->viewWithVars(get_defined_vars()));
    }

    /**
     * Event reports.
     */
    public function events(Request $request)
    {
        $title = "Event";
        $query = $this->eventModel->with(['customer', 'orders']);

        $this->applyDateFilter($query, $request, 'start_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('event_name', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customer) use ($search) {
                        $customer->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        $events = $query->latest('start_date')
            ->paginate(15)
            ->withQueryString();

        return view($this->pathInitialize . '.events', $this->viewWithVars(get_defined_vars()));
    }

    /**
     * Order reports.
     */
    public function orders(Request $request)
    {
        $title = "Order";
        $query = $this->orderModel->with(['event.customer']);

        $this->applyDateFilter($query, $request, 'created_at');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('event.customer', function ($customer) use ($search) {
                        $customer->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        $orders = $query->latest()
            ->paginate(15)
            ->withQueryString();

        return view($this->pathInitialize . '.orders', $this->viewWithVars(get_defined_vars()));
    }

    /**
     * Payment reports.
     */
    public function payments(Request $request)
    {
        $title = "Payment";
        $query = Payment::with(['invoice.event.customer', 'invoice.order', 'paymentMethod', 'status']);

        $this->applyDateFilter($query, $request, 'paid_at');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($payments) use ($search) {
                $payments->where('payment_number', 'like', "%{$search}%")
                    ->orWhereHas('invoice.event', function ($event) use ($search) {
                        $event->where('event_number', 'like', "%{$search}%")
                            ->orWhereHas('customer', function ($customer) use ($search) {
                                $customer->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $payments = $query->latest('paid_at')
            ->paginate(15)
            ->withQueryString();

        return view($this->pathInitialize . '.payments', $this->viewWithVars(get_defined_vars()));
    }

    /**
     * Settlement reports.
     */
    public function settlements(Request $request)
    {
        $title = "Settlement";
        $query = OrderReturn::with(['event.customer', 'status', 'items']);

        $this->applyDateFilter($query, $request, 'returned_at');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($returns) use ($search) {
                $returns->where('return_number', 'like', "%{$search}%")
                    ->orWhereHas('event', function ($event) use ($search) {
                        $event->where('event_number', 'like', "%{$search}%")
                            ->orWhereHas('customer', function ($customer) use ($search) {
                                $customer->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $settlements = $query->latest('returned_at')
            ->paginate(15)
            ->withQueryString();

        return view($this->pathInitialize . '.settlements', $this->viewWithVars(get_defined_vars()));
    }

    /**
     * Inventory reports.
     */
    public function inventory(Request $request)
    {
        $title = "Inventory";
        $query = $this->inventoryItemModel->with(['inventoryCategory', 'unit', 'status']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($items) use ($search) {
                $items->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhereHas('inventoryCategory', function ($category) use ($search) {
                        $category->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $this->applyDateFilter($query, $request, 'created_at');

        $items = $query->latest()
            ->paginate(15)
            ->withQueryString();

        return view($this->pathInitialize . '.inventory', $this->viewWithVars(get_defined_vars()));
    }

    /**
     * Customer reports.
     */
    public function customers(Request $request)
    {
        $title = "Customer";
        $query = $this->customerModel->with(['events', 'status']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('cnic_no', 'like', "%{$search}%");
            });
        }

        $this->applyDateFilter($query, $request, 'created_at');

        $customers = $query->latest()
            ->paginate(15)
            ->withQueryString();

        return view($this->pathInitialize . '.customers', $this->viewWithVars(get_defined_vars()));
    }

    /**
     * Reusable date filters.
     */
    private function applyDateFilter($query, Request $request, string $column)
    {
        if ($request->filled('from_date')) {
            $query->whereDate($column, '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate($column, '<=', $request->to_date);
        }

        return $query;
    }
}
