<div class="page-wrapper" style="font-family:'Segoe UI', Tahoma, sans-serif; color:#333; max-width:900px; margin:auto; font-size:12px; padding:0;">


<!-- TITLE -->

    <h2 style="text-align:center; 
           margin:0; 
           font-size:16px; 
           font-weight:bold;
           font-family:Tahoma; 
           border-bottom:1px solid #ccc; 
           padding:4px 0;">
        QUOTATION
    </h2>

    <!-- CUSTOMER DETAILS -->
    <table width="100%" style="margin-bottom:8px;" >
        <tr>
            <!-- LEFT SIDE -->
            <td width="70%" style="vertical-align:top; font-size:13px; line-height:1.4; font-family:Tahoma;">

                <p style="font-weight:600; margin-bottom:5px; font-size:13px;">To</p>
                <p style="margin:0;font-weight:bold;">{{ $quotation->company->name }}</p>
                <p style="margin:0;">{{ $quotation->company->address }}</p>
                <p style="margin:0;">{{ $quotation->company->country }} - {{ $quotation->company->postal_code }}</p>
                <!-- <p style="margin:0 0 8px 0;">{{ $quotation->company->postal_code }}</p> -->
                

            </td>

            <!-- RIGHT SIDE -->
            <td width="30%" style="vertical-align:top;font-family:Tahoma; text-align:left; font-size:13px; line-height:1.4;">

                <p style="margin:3px 0;"><b>Quotation No:</b> {{ $quotation->quotation_no }}</p>
                <p style="margin:3px 0;"><b>Date:</b>
                    {{ \Carbon\Carbon::parse($quotation->created_at)->format('d-M-Y') }}</p>
                <p style="margin:3px 0;"><b>Representative:</b> {{ $quotation->employee->username ?? 'N/A' }}</p>
                <p style="margin:3px 0;"><b>Designation:</b> {{ $quotation->employee->designation->name ?? 'N/A' }}</p>
                <p style="margin:3px 0;"><b>Contact:</b> {{ $quotation->employee->phone ?? 'N/A' }}</p>
                <br>
                <!-- <p style="margin:3px 0;"><b>Email:</b> {{ $quotation->employee->email ?? 'N/A' }}</p> -->

            </td>
        </tr>
    </table>

            <table width="100%">  
                  <tr>   <td>   
                <p style="font-weight:600; margin-top:6px; font-size:13px;">Attention to:</p>
                <p style="font-style:italic; font-weight:bold; color:#000; margin:0; font-size:11px">
                 {{ $quotation->contacts->contact_person}} ( {{ $quotation->contacts->designation}} , PH: {{ $quotation->contacts->hp_no}} , Email: {{ $quotation->contacts->email}} )
                </p>
             </td>  </tr>
            </table>   

            
    <!-- PROJECT DETAILS -->
    <table width="100%" style="margin-bottom:10px; border-top:2px solid #ccc; border-bottom:2px solid #ccc;">
        <tr>
            <td style="padding:3px; font-size:12px; text-align:justify;">
                <strong>Project:</strong> {{ $quotation->other_info }}
            </td>
        </tr>
    </table>

    <!-- INTRO LINE -->
    <p style="margin:5px 0 10px 0;">We thank you for your invitation to quote, and we are pleased to submit our quotation as below:</p>

    <!-- ITEMS TABLE -->
    <table width="100%" border="1" cellspacing="0" cellpadding="4" style="border-collapse:collapse; margin-bottom:10px; font-size:12px; font-family:Tahoma;">
        <thead>
            <tr style="background-color:#f2f2f2;">
                <th style="padding:5px;">S.NO.</th>
                <th style="padding:5px;">DESCRIPTION OF THE WORK</th>
                <th style="padding:5px;">QTY</th>
                <th style="padding:5px;">UOM</th>
                <th style="padding:5px;">UNIT PRICE</th>
                <th style="padding:5px;">AMOUNT ($)</th>
            </tr>
        </thead>
        <tbody>
            @php
                $subTotal = 0;
                foreach($quotation->items as $item) { $subTotal += $item['amount']; }
                $gst = $subTotal * 0.09;
                $grandTotal = $subTotal + $gst;
            @endphp
            @foreach($quotation->items as $item)
            <tr>
                <td style="padding:4px;">{{ $item['sno'] }}</td>
                <td style="padding:4px; text-align:left;">{{ $item['description'] }}</td>
                <td style="padding:4px;">{{ $item['qty'] }}</td>
                <td style="padding:4px;">{{ $item['uom'] }}</td>
                <td style="padding:4px; text-align:right">${{ number_format($item['unit'],2) }}</td>
                <td style="padding:4px; text-align:right">${{ number_format($item['amount'],2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="5" style="text-align:right;"><strong>Sub Total</strong></td>
                <td style="text-align:right; font-weight:bold;">${{ number_format($subTotal,2) }}</td>
            </tr>
            <tr>
                <td colspan="5" style="text-align:right;"><strong>GST 9%</strong></td>
                <td style="text-align:right; font-weight:bold;">${{ number_format($gst,2) }}</td>
            </tr>
            <tr>
                <td colspan="5" style="text-align:right;"><strong>Grand Total</strong></td>
                <td style="text-align:right; font-weight:bold;">${{ number_format($grandTotal,2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- TERMS & CONDITIONS -->
     <div style="border-bottom:1px solid #ccc; padding:6px 0; font-size:12px; line-height:1.4; margin-bottom:10px;">
    <h5 style="margin:5px 0;">Terms & Conditions:</h5>
    <ol style="margin:0 0 10px 20px; padding:0;">
        <li>Work will only be scheduled & carried out upon this Quotation is acknowledged or issued a Purchase Order. No cancellation is allowed.</li>
        <li>Payment Terms: 7 days.</li>
        <li>Price is quoted based on your job requirement only. Any reworks/modifications will be charged additionally.</li>
        <li>Prices quoted are in Singapore Dollars.</li>
        <li>All prices are subjected to GST.</li>
        <li>Validity of this quotation: 30 days.</li>
    </ol>
    </div>
    <!-- CLOSING NOTE -->
    <p style="margin:5px 0;">We trust the quotation meets with your requirement. Please do not hesitate to contact Mr. {{ $quotation->employee->username ?? 'N/A' }} ({{ $quotation->employee->phone ?? 'N/A' }}) for any clarification.</p>
    <p style="margin:5px 0 10px 0;">Thank you and look forward to being of service to you and your esteemed company.</p>
    <br>
    <!-- SIGNATURE TABLE -->
    <table width="100%" style=" margin-bottom:20px;font-size:11px; font-family:Tahoma; ">
        <tr>
            <td width="60%" style="vertical-align:top;">
                <p style="font-size:13px; font-weight:bold; margin-bottom:5px;">QUALITY TECHNOLOGY PTE LTD</p>
                <br>
                <p><b>Name                :</b> JALEEL NOUROULLAH</p>
                <br><p><b>Designation          :</b> DIRECTOR</p>
                <br><p><b>Signature & Stamp    :</b></p>
                <br><p style="margin-top:15px;"><b>Date :</b><u>{{ \Carbon\Carbon::parse($quotation->created_at)->format('d-M-Y') }}</u></p>
            </td>

            <td width="40%" style="vertical-align:top;">
                <p style="font-size:13px; font-weight:bold; margin-bottom:5px;">{{ $quotation->company->name }}</p>
                <br>
                <p><b>Name :</b> _______________________</p>
                <br><p><b>Designation :</b> _______________________</p>
                <br><p><b>Signature & Stamp :</b></p>
                <br><p style="margin-top:15px;"><b>Date :</b> ____________</p>
                
            </td>
        </tr>
    </table>

</div>
