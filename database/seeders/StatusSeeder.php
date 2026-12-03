<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            //User
            ['model' => 'User', 'name' => 'active'],
            ['model' => 'User', 'name' => 'de-active'],

            //EventCategory
            ['model' => 'EventCategory', 'name' => 'active'],
            ['model' => 'EventCategory', 'name' => 'de-active'],

            //Inventory category
            ['model' => 'InventoryCategory', 'name' => 'active'],
            ['model' => 'InventoryCategory', 'name' => 'de-active'],

            //Customer
            ['model' => 'Customer', 'name' => 'active'],
            ['model' => 'Customer', 'name' => 'de-active'],

            //Unit
            ['model' => 'Unit', 'name' => 'active'],
            ['model' => 'Unit', 'name' => 'de-active'],

            //Inventory Item
            ['model' => 'InventoryItem', 'name' => 'active'],
            ['model' => 'InventoryItem', 'name' => 'de-active'],

            //Event
            ['model' => 'Event', 'name' => 'pending'],
            ['model' => 'Event', 'name' => 'Getting Ready'],
            ['model' => 'Event', 'name' => 'Confirmed'],
            ['model' => 'Event', 'name' => 'In Progress'],
            ['model' => 'Event', 'name' => 'Cancelled'],
            ['model' => 'Event', 'name' => 'Completed'],

            //Payment Method
            ['model' => 'PaymentMethod', 'name' => 'active'],
            ['model' => 'PaymentMethod', 'name' => 'de-active'],

            //Inventory Transaction
            ['model' => 'InventoryTransaction', 'name' => 'purchase'],
            ['model' => 'InventoryTransaction', 'name' => 'adjustment'],
            ['model' => 'InventoryTransaction', 'name' => 'reserved'],
            ['model' => 'InventoryTransaction', 'name' => 'released'],
            ['model' => 'InventoryTransaction', 'name' => 'issued'],
            ['model' => 'InventoryTransaction', 'name' => 'returned'],
            ['model' => 'InventoryTransaction', 'name' => 'damaged'],
            ['model' => 'InventoryTransaction', 'name' => 'lost'],

            //Event Return Item
            ['model' => 'EventReturnItem', 'name' => 'Pending Return'],
            ['model' => 'EventReturnItem', 'name' => 'Partially Returned'],
            ['model' => 'EventReturnItem', 'name' => 'Returned'],
            ['model' => 'EventReturnItem', 'name' => 'Damaged'],
            ['model' => 'EventReturnItem', 'name' => 'Lost'],

            //Package
            ['model' => 'Package', 'name' => 'active'],
            ['model' => 'Package', 'name' => 'de-active'],

            //Service
            ['model' => 'Service', 'name' => 'active'],
            ['model' => 'Service', 'name' => 'de-active'],

            //Expense Category
            ['model' => 'ExpenseCategory', 'name' => 'active'],
            ['model' => 'ExpenseCategory', 'name' => 'de-active'],

            //Order
            ['model' => 'Order', 'name' => 'Draft'],
            ['model' => 'Order', 'name' => 'Pending'],
            ['model' => 'Order', 'name' => 'Confirmed'],
            ['model' => 'Order', 'name' => 'In Progress'],
            ['model' => 'Order', 'name' => 'Completed'],
            ['model' => 'Order', 'name' => 'Cancelled'],

            //Order Return
            ['model' => 'OrderReturn', 'name' => 'Pending'],
            ['model' => 'OrderReturn', 'name' => 'Inspecting'],
            ['model' => 'OrderReturn', 'name' => 'Finalized'],
            ['model' => 'OrderReturn', 'name' => 'Completed'],

            //Payment
            ['model' => 'Payment', 'name' => 'Pending'],
            ['model' => 'Payment', 'name' => 'Completed'],
            ['model' => 'Payment', 'name' => 'Failed'],
            ['model' => 'Payment', 'name' => 'Refunded'],

            //Invoice
            ['model' => 'Invoice', 'name' => 'Draft'],
            ['model' => 'Invoice', 'name' => 'Pending'],
            ['model' => 'Invoice', 'name' => 'Paid'],
            ['model' => 'Invoice', 'name' => 'Partial'],
            ['model' => 'Invoice', 'name' => 'Overdue'],

            //Designation
            ['model' => 'Designation', 'name' => 'active'],
            ['model' => 'Designation', 'name' => 'de-active'],

            //Employee
            ['model' => 'Employee', 'name' => 'active'],
            ['model' => 'Employee', 'name' => 'de-active'],
            ['model' => 'Employee', 'name' => 'resigned'],
            ['model' => 'Employee', 'name' => 'terminated'],

            //Employee Compensation
            ['model' => 'EmployeeCompensation', 'name' => 'active'],
            ['model' => 'EmployeeCompensation', 'name' => 'de-active'],

            //Employee Attendance
            ['model' => 'EmployeeAttendance', 'name' => 'present'],
            ['model' => 'EmployeeAttendance', 'name' => 'absent'],
            ['model' => 'EmployeeAttendance', 'name' => 'half_day'],
            ['model' => 'EmployeeAttendance', 'name' => 'leave'],
            ['model' => 'EmployeeAttendance', 'name' => 'holiday'],
            ['model' => 'EmployeeAttandence', 'name' => 'present'],
            ['model' => 'EmployeeAttandence', 'name' => 'absent'],
            ['model' => 'EmployeeAttandence', 'name' => 'half_day'],
            ['model' => 'EmployeeAttandence', 'name' => 'leave'],
            ['model' => 'EmployeeAttandence', 'name' => 'holiday'],

            //Employee Advance
            ['model' => 'EmployeeAdvance', 'name' => 'pending'],
            ['model' => 'EmployeeAdvance', 'name' => 'approved'],
            ['model' => 'EmployeeAdvance', 'name' => 'rejected'],
            ['model' => 'EmployeeAdvance', 'name' => 'disbursed'],
            ['model' => 'EmployeeAdvance', 'name' => 'settled'],

            //Payroll
            ['model' => 'Payroll', 'name' => 'draft'],
            ['model' => 'Payroll', 'name' => 'approved'],
            ['model' => 'Payroll', 'name' => 'partially_paid'],
            ['model' => 'Payroll', 'name' => 'paid'],
            ['model' => 'Payroll', 'name' => 'cancelled'],

            //Payroll Payment
            ['model' => 'PayrollPayment', 'name' => 'paid'],
            ['model' => 'PayrollPayment', 'name' => 'unpaid'],

            //Slider
            ['model' => 'Slider', 'name' => 'active'],
            ['model' => 'Slider', 'name' => 'de-active'],

            //Review
            ['model' => 'Review', 'name' => 'active'],
            ['model' => 'Review', 'name' => 'de-active'],

            //Frequently asked questions
            ['model' => 'FrequentlyAskedQuestion', 'name' => 'active'],
            ['model' => 'FrequentlyAskedQuestion', 'name' => 'de-active'],

            //Gallery publishing workflow
            ['model' => 'Gallery', 'name' => 'draft'],
            ['model' => 'Gallery', 'name' => 'pending review'],
            ['model' => 'Gallery', 'name' => 'scheduled'],
            ['model' => 'Gallery', 'name' => 'published'],
            ['model' => 'Gallery', 'name' => 'archived'],

            //Blog
            ['model' => 'Blog', 'name' => 'draft'],
            ['model' => 'Blog', 'name' => 'pending review'],
            ['model' => 'Blog', 'name' => 'scheduled'],
            ['model' => 'Blog', 'name' => 'published'],
            ['model' => 'Blog', 'name' => 'archived'],
        ];

        foreach ($data as $item) {
            $status = Status::firstOrNew($item);
            $status->toFill($item);
            $status->save();
        }
    }
}
