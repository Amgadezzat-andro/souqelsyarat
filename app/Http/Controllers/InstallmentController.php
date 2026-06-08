<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InstallmentController extends Controller
{
    public function index()
    {
        // جلب نسب الفائدة من الإعدادات
        $interestRates = \App\Models\Setting::get('installment_interest_rates', []);
        
        // إذا لم تكن موجودة، استخدم القيم الافتراضية
        if (empty($interestRates)) {
            $interestRates = [15.5, 16, 16.5, 17, 17.5, 18, 18.5, 19, 19.5, 20];
        }
        
        return view('installment.calculator', compact('interestRates'));
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'car_price' => 'required|numeric|min:0',
            'down_payment' => 'required|numeric|min:0',
            'term_months' => 'required|integer|min:12|max:84',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'admin_fees' => 'nullable|numeric|min:0',
        ]);

        // المبلغ المتبقي بعد المقدم
        $principal = $validated['car_price'] - $validated['down_payment'];
        $termMonths = $validated['term_months'];
        $adminFees = $validated['admin_fees'] ?? 0;
        
        // عدد السنوات
        $termYears = $termMonths / 12;
        
        // نسبة الفائدة الإجمالية = نسبة الفائدة السنوية × عدد السنوات
        $totalInterestRate = ($validated['interest_rate'] / 100) * $termYears;
        
        // حساب الفائدة = المبلغ المتبقي × نسبة الفائدة الإجمالية
        $totalInterest = $principal * $totalInterestRate;
        
        // إجمالي المبلغ = المبلغ المتبقي + الفائدة
        $totalAmount = $principal + $totalInterest;
        
        // القسط الشهري = إجمالي المبلغ ÷ عدد الأشهر
        $emi = $totalAmount / $termMonths;
        
        // إجمالي المدفوع = إجمالي المبلغ + الرسوم الإدارية
        $totalPayment = $totalAmount + $adminFees;

        return response()->json([
            'monthly_payment' => round($emi, 2),
            'total_payment' => round($totalPayment, 2),
            'total_interest' => round($totalInterest, 2),
            'admin_fees' => $adminFees,
        ]);
    }
}
