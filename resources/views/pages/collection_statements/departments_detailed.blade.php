@extends('layouts.print_p')

@section('title','Collection Statement')

@section('styles')
    <style>
        @page {
            size: letter landscape
        }
    </style>
@endsection

@section('content')

    <div class="container">

            <table>
                <thead>

                <tr>
                    <td colspan="13" class="clinic_name">{{auth()->user()->clinic->name}}</td>
                </tr>
                <tr>
                    <td colspan="13" class="page-title">Department Wise Detailed View</td>
                </tr>
                <tr>
                    <td colspan="13" class="page-info">Report From {{date('d-m-Y',strtotime($start_date))}}
                        to {{date('d-m-Y',strtotime($end_date))}}</td>
                </tr>
                </thead>
                <tbody>
                <div style="display: none">
                    {{$total_total = 0}}
                    {{$total_cash = 0}}
                    {{$total_knet = 0}}
                    {{$total_visa = 0}}
                    {{$total_master = 0}}
                    {{$total_link = 0}}
                    {{$total_knet_link = 0}}
                    {{$total_credit_link = 0}}
                    {{$total_deema_link = 0}}
                    {{$total_kib_link = 0}}
                    {{$total_balance = 0}}
                    {{$total_paid = 0}}
                </div>
                @foreach($data as $row)

                    <tr>
                    <td colspan="13" class="account_name">
                        {{$row->name}}
                    </td>
                </tr>

                <tr class="bg-primary text-white">
                    <th>Date / Time</th>
                    <th>Invoice No.</th>
                    <th class="text-right">Amount</th>
                    <th class="text-right">Cash</th>
                    <th class="text-right">K-Net</th>
                    <th class="text-right">VISA</th>
                    <th class="text-right">Master Card</th>
                    <th class="text-right">K-Net Link</th>
                    <th class="text-right">Credit Card Link</th>
                    <th class="text-right">Deema Link</th>
                    <th class="text-right">KIB Link</th>
                    <th class="text-right">Balance</th>
                    <th class="text-right">Collection</th>
                </tr>


                @foreach($row->invoices as $invoice)

                    <tr>
                        <td nowrap>{{date('d-m-Y H:i', strtotime( $invoice->created_at))}}</td>
                        <td>{{$invoice->invoice_no}}</td>
                        <td class="text-right">{{$invoice->total <= 0 ? '-' : number_format($invoice->total,3)}}</td>
                        <td class="text-right">{{$invoice->cash <= 0 ? '-' : number_format($invoice->cash,3)}}</td>
                        <td class="text-right">{{$invoice->knet <= 0 ? '-' : number_format($invoice->knet,3)}}</td>
                        <td class="text-right">{{$invoice->visa <= 0 ? '-' : number_format($invoice->visa,3)}}</td>
                        <td class="text-right">{{$invoice->master <= 0 ? '-' : number_format($invoice->master,3)}}</td>
                        <td class="text-right">{{$invoice->knet_link <= 0 ? '-' : number_format($invoice->knet_link,3)}}</td>
                        <td class="text-right">{{$invoice->credit_link <= 0 ? '-' : number_format($invoice->credit_link,3)}}</td>
                        <td class="text-right">{{$invoice->deema_link <= 0 ? '-' : number_format($invoice->deema_link,3)}}</td>
                        <td class="text-right">{{$invoice->kib_link <= 0 ? '-' : number_format($invoice->kib_link,3)}}</td>
                        <td class="text-right">{{$invoice->balance <= 0 ? '-' : number_format($invoice->balance,3)}}</td>
                        <td class="text-right">{{$invoice->cash + $invoice->knet + $invoice->visa + $invoice->master + $invoice->knet_link + $invoice->credit_link + $invoice->deema_link + $invoice->kib_link <= 0 ? '-' : number_format($invoice->cash + $invoice->knet + $invoice->visa + $invoice->master + $invoice->knet_link + $invoice->credit_link + $invoice->deema_link + $invoice->kib_link,3)}}</td>
                    </tr>

                @endforeach
                <tr>
                    <th colspan="2">{{$row->name}}'s Total</th>
                    <th class="text-right">{{$row->invoices->sum('total') <= 0 ? '-' : number_format($row->invoices->sum('total'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('cash') <= 0 ? '-' : number_format($row->invoices->sum('cash'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('knet') <= 0 ? '-' : number_format($row->invoices->sum('knet'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('visa') <= 0 ? '-' : number_format($row->invoices->sum('visa'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('master') <= 0 ? '-' : number_format($row->invoices->sum('master'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('knet_link') <= 0 ? '-' : number_format($row->invoices->sum('knet_link'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('credit_link') <= 0 ? '-' : number_format($row->invoices->sum('credit_link'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('deema_link') <= 0 ? '-' : number_format($row->invoices->sum('deema_link'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('kib_link') <= 0 ? '-' : number_format($row->invoices->sum('kib_link'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('balance') <= 0 ? '-' : number_format($row->invoices->sum('balance'),3) }}</th>
                    <th class="text-right">{{$row->invoices->sum('cash') + $row->invoices->sum('knet') + $row->invoices->sum('visa') + $row->invoices->sum('master') +$row->invoices->sum('knet_link') + $row->invoices->sum('credit_link') + $row->invoices->sum('deema_link') + $row->invoices->sum('kib_link') <= 0 ? '-' : number_format($row->invoices->sum('cash') + $row->invoices->sum('knet') + $row->invoices->sum('visa') + $row->invoices->sum('master') + $row->invoices->sum('knet_link') + $row->invoices->sum('credit_link') + $row->invoices->sum('deema_link') + $row->invoices->sum('kib_link') ,3) }}</th>
                </tr>

                    <div style="display: none">
                        {{$total_total += $row->invoices->sum('total')}}
                        {{$total_cash += $row->invoices->sum('cash')}}
                        {{$total_knet += $row->invoices->sum('knet')}}
                        {{$total_visa += $row->invoices->sum('visa')}}
                        {{$total_master += $row->invoices->sum('master')}}
                        {{$total_link += $row->invoices->sum('knet_link') + $row->invoices->sum('credit_link') + $row->invoices->sum('deema_link') + $row->invoices->sum('kib_link')}}
                        {{$total_knet_link += $row->invoices->sum('knet_link')}}
                        {{$total_credit_link += $row->invoices->sum('credit_link')}}
                        {{$total_deema_link += $row->invoices->sum('deema_link')}}
                        {{$total_kib_link += $row->invoices->sum('kib_link')}}
                        {{$total_balance += $row->invoices->sum('balance')}}
                        {{$total_paid += $row->invoices->sum('cash') + $row->invoices->sum('knet') + $row->invoices->sum('visa') + $row->invoices->sum('master') + $row->invoices->sum('knet_link') + $row->invoices->sum('credit_link') + $row->invoices->sum('deema_link') + $row->invoices->sum('kib_link')}}
                    </div>

                @endforeach
                <tr>
                    <th colspan="2">Grand Total</th>
                    <th class="text-right">{{$total_total > 0 ? number_format($total_total,3) : '-' }}</th>
                    <th class="text-right">{{$total_cash > 0 ? number_format($total_cash,3) : '-' }}</th>
                    <th class="text-right">{{$total_knet > 0 ? number_format($total_knet,3) : '-' }}</th>
                    <th class="text-right">{{$total_visa > 0 ? number_format($total_visa,3) : '-' }}</th>
                    <th class="text-right">{{$total_master > 0 ? number_format($total_master,3) : '-' }}</th>
                    <th class="text-right">{{$total_knet_link > 0 ? number_format($total_knet_link,3) : '-' }}</th>
                    <th class="text-right">{{$total_credit_link > 0 ? number_format($total_credit_link,3) : '-' }}</th>
                    <th class="text-right">{{$total_deema_link > 0 ? number_format($total_deema_link,3) : '-' }}</th>
                    <th class="text-right">{{$total_kib_link > 0 ? number_format($total_kib_link,3) : '-' }}</th>
                    <th class="text-right">{{$total_balance > 0 ? number_format($total_balance,3) : '-' }}</th>
                    <th class="text-right">{{$total_paid > 0 ? number_format($total_paid,3) : '-' }}</th>
                </tr>
                </tbody>

            </table>
{{--            <div style="page-break-after: always"></div>--}}

    </div>



@endsection
