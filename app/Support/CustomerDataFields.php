<?php

namespace App\Support;

/**
 * Customer Data ke saare columns yahi se aate hain
 * (table list, demo Excel, import, export).
 * Naya column add karna ho to yaha line add karein + database me column banayein.
 *
 * type: text | long | date | money | mobile | yesno | select:A,B
 * Image / file wala koi column nahi hai.
 */
class CustomerDataFields
{
    /** Ye column khali hue to wo row import nahi hogi */
    public const REQUIRED = ['customerName', 'mobileNo'];

    public static function groups(): array
    {
        return [
            'Customer' => [
                'customerName' => ['Customer Name', 'text'],
                'mobileNo'     => ['Mobile No', 'mobile'],
                'email'        => ['Email', 'text'],
                'address'      => ['Address', 'long'],
                'cityName'     => ['City', 'text'],
                'stateName'    => ['State', 'text'],
                'pincode'      => ['Pincode', 'text'],
                'panNo'        => ['PAN No', 'text'],
                'aadharCardNo' => ['Aadhar Card No', 'text'],
                'gstNo'        => ['GST No', 'text'],
            ],
            'Lead & Quotation' => [
                'leadNo'               => ['Lead ID', 'text'],
                'leadDate'             => ['Lead Date', 'date'],
                'quotationNo'          => ['Q. No', 'text'],
                'quotationDate'        => ['Q. Date', 'date'],
                'salesExecutive'       => ['Sales Executive', 'text'],
                'enquirySource'        => ['Enquiry Source', 'text'],
                'enquiryType'          => ['Enquiry Type', 'text'],
                'profession'           => ['Profession', 'text'],
                'expectedPurchaseDate' => ['Expected Purchase Date', 'date'],
                'expectedDeliveryDate' => ['Expected Delivery Date', 'date'],
                'expectedDeliveryTime' => ['Expected Delivery Time', 'text'],
                'followUpDate'         => ['Follow-up Date', 'date'],
                'leadStatus'           => ['Lead Status', 'text'],
                'enquiryStatus'        => ['Enquiry Status', 'text'],
                'dmsEnquiryNo'         => ['DMS Enquiry No', 'text'],
                'dmsEnquiryDate'       => ['DMS Enquiry Date', 'date'],
                'customerRating'       => ['Customer Rating', 'text'],
            ],
            'Booking' => [
                'bookingNo'        => ['Booking No', 'text'],
                'bookingDate'      => ['Booking Date', 'date'],
                'requiredChoiceNo' => ['Required Choice No', 'yesno'],
                'suggestNo'        => ['Suggest No', 'text'],
            ],
            'Nominee' => [
                'nomineeName'        => ['Nominee Name', 'text'],
                'nomineeDateOfBirth' => ['Nominee DOB', 'date'],
                'relationNominee'    => ['Relation With Nominee', 'text'],
            ],
            'Vehicle & Purchase' => [
                'modelName'        => ['Model', 'text'],
                'variantName'      => ['Variant', 'text'],
                'colourName'       => ['Colour', 'text'],
                'chassisNo'        => ['Chassis No', 'text'],
                'batteryNo'        => ['Battery No', 'text'],
                'motorNo'          => ['Motor No', 'text'],
                'keyNo'            => ['Key No', 'text'],
                'chargerNo'        => ['Charger No', 'text'],
                'purchasePrice'    => ['Purchase Price', 'money'],
                'purchasePriceTax' => ['Purchase Price Tax %', 'money'],
            ],
            'Price' => [
                'exShowroomPrice'       => ['Ex-Showroom Price', 'money'],
                'subsidyAmount'         => ['Subsidy Amount', 'money'],
                'insuranceCharge'       => ['Insurance Charge', 'money'],
                'roadSideAssistance'    => ['Road Side Assistance', 'money'],
                'rtoRegistrationCharge' => ['RTO & Registration Charges', 'money'],
                'exWarrantyCharge'      => ['Ex. Warranty (3+2)', 'money'],
                'hypothecationCharge'   => ['Hypothecation Charges', 'money'],
                'hsrpCharge'            => ['HSRP Charge', 'money'],
                'pdiCharge'             => ['PDI Charge', 'money'],
                'accessories'           => ['Accessories', 'long'],
                'accessoriesAmount'     => ['Accessories Amount', 'money'],
                'discount'              => ['Discount', 'money'],
                'schemeDiscount'        => ['Scheme Discount', 'money'],
                'exchangeDiscount'      => ['Exchange Discount', 'money'],
                'totalAmount'           => ['Total Amount', 'money'],
                'actualAmount'          => ['Vehicle Amount', 'money'],
                'invoiceAmount'         => ['Invoice Amount', 'money'],
            ],
            'Finance' => [
                'paymentType'      => ['Payment Type', 'select:CASH,BANK,FINANCE'],
                'financeBy'        => ['Finance Done By', 'text'],
                'financeExecutive' => ['Finance Executive', 'text'],
                'financeScheme'    => ['Finance Scheme', 'text'],
                'loanROI'          => ['Loan ROI', 'money'],
                'marginMoney'      => ['Margin Money (Down Payment)', 'money'],
                'financeAmount'    => ['Finance Amount', 'money'],
                'emiAmount'        => ['EMI', 'money'],
                'tenureInMonth'    => ['Tenure (Months)', 'text'],
                'processingCharge' => ['Processing Charge', 'money'],
                'stampDuty'        => ['Stamp Duty', 'money'],
                'doCharge'         => ['Do Charge', 'money'],
                'otherCharge'      => ['Other Charge', 'money'],
                'financeStatus'    => ['Finance Status', 'text'],
            ],
            'Exchange & Broker' => [
                'changeVehicle'           => ['Change Current Vehicle', 'yesno'],
                'existingCustomerModel'   => ['Existing Customer Model', 'text'],
                'existingCustomerVariant' => ['Existing Customer Variant', 'text'],
                'existingVehicleYear'     => ['Existing Vehicle Year', 'text'],
                'customerExpectedPrice'   => ['Customer Expected Price', 'money'],
                'marketPrice'             => ['Market Price', 'money'],
                'differenceAmount'        => ['Difference Amount', 'money'],
                'brokerName'              => ['Broker Name', 'text'],
                'brokerAmount'            => ['Broker Amount', 'money'],
                'brokerStatus'            => ['Broker Status', 'text'],
                'rtoNo'                   => ['Old Vehicle RTO No', 'text'],
            ],
            'Delivery Checklist' => [
                'warrantyBook'      => ['Warranty Book', 'yesno'],
                'odoMeter'          => ['Odo Meter', 'text'],
                'matin'             => ['Matin', 'yesno'],
                'grabRail'          => ['Grab Rail', 'yesno'],
                'lhMirror'          => ['LH Mirror', 'yesno'],
                'rhMirror'          => ['RH Mirror', 'yesno'],
                'toolKit'           => ['Tool Kit', 'yesno'],
                'ladiesFootrest'    => ['Ladies Footrest', 'yesno'],
                'manual'            => ['Manual', 'yesno'],
                'crashGuard'        => ['Crash Guard', 'yesno'],
                'frontTyrePressure' => ['Front Tyre Pressure', 'yesno'],
                'rearTyrePressure'  => ['Rear Tyre Pressure', 'yesno'],
            ],
            'Invoice' => [
                'dmsInvoiceNo'   => ['DMS Invoice No', 'text'],
                'dmsInvoiceDate' => ['DMS Invoice Date', 'date'],
            ],
            'Insurance' => [
                'policyNo'      => ['Policy No', 'text'],
                'companyName'   => ['Insurance Company', 'text'],
                'insuranceDate' => ['Insurance Date', 'date'],
                'dueDate'       => ['Due Date', 'date'],
            ],
            'RTO' => [
                'rtoApplicationNo'    => ['RTO Application No', 'text'],
                'rtoApplicationDate'  => ['RTO Application Date', 'date'],
                'rtoRegistrationNo'   => ['RTO Registration No', 'text'],
                'rtoRegistrationDate' => ['RTO Registration Date', 'date'],
            ],
            'Warranty, Subsidy & HSRP' => [
                'extendedWarrantyBattery' => ['Battery Extended Warranty', 'text'],
                'subsidyToken'            => ['Subsidy Token', 'yesno'],
                'subsidyStatus'           => ['Subsidy Status', 'select:Approved,Rejected'],
                'numberPlateFitment'      => ['Number Plate Fitment', 'yesno'],
            ],
        ];
    }

    /** ['customerName' => ['Customer Name', 'text'], ...] */
    public static function all(): array
    {
        return array_merge(...array_values(self::groups()));
    }

    public static function keys(): array
    {
        return array_keys(self::all());
    }

    /** RTO Register jaisa Complete / Pending (images ke bina) */
    public static function steps(array $r): array
    {
        $filled = fn (...$keys) => !array_filter($keys, fn ($k) => ($r[$k] ?? '') === '');

        return [
            'Invoice'       => $filled('dmsInvoiceNo', 'dmsInvoiceDate'),
            'Insurance'     => $filled('policyNo', 'companyName', 'insuranceDate', 'dueDate'),
            'RTO'           => $filled('rtoApplicationNo', 'rtoApplicationDate', 'rtoRegistrationNo', 'rtoRegistrationDate'),
            'Ext. Warranty' => $filled('extendedWarrantyBattery'),
            'Subsidy'       => ($r['subsidyToken'] ?? '') === 'No'
                               || (($r['subsidyToken'] ?? '') === 'Yes' && $filled('subsidyStatus')),
            'HSRP'          => $filled('numberPlateFitment'),
        ];
    }
}
