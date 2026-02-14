

<div style="font-family: 'Segoe UI', Tahoma, sans-serif; color:#333; max-width: 900px;">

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

    <!-- SUBJECT -->
    <table width="100%"
        style="margin-bottom:8px; border-top:2px solid #ccc; border-bottom:2px solid #ccc; font-family:Tahoma; padding:5px 0;">
        <tr>
            <td width="20%" style="font-weight:600; font-size:13x;">
                Subject:
            </td>

            <td width="80%" style="text-align:center; padding-right:82px;font-weight:bold; font-size:13x;">
                QUOTATION FOR SUPPLY OF WORKERS
            </td>
        </tr>
    </table>


    <!-- INTRO -->
    <p style="margin-bottom:8px; font-size:12px;">
        With reference to the requirement, we are pleased to submit our best quotation for your kind consideration.
    </p>

    <!-- WORKER TABLE -->
    <table width="100%" border="1" style="border-collapse:collapse; margin-bottom:10px; margin:auto; font-family:Tahoma;">
        <!-- CENTER ONLY THE HEADING -->
    <thead style="text-align:center;">
        <tr style="background:#f4f6f8; border-bottom:1px solid #ddd;">
            <th style="padding:8px; font-size:12px;">Designation / Job Title</th>
            <th style="padding:8px; font-size:12px;">
                BASIC / Day<br>
                <small>(Inc. Sunday/PH up to 10 hours)</small>
            </th>
            <th style="padding:8px; font-size:12px;">
                Over Time (OT)<br>After 19.00pm
            </th>
        </tr>
    </thead>

    <!-- FORCE BODY TO LEFT -->
    <tbody style="text-align:center !important;">
        @foreach($quotation->items as $item)
        <tr style="border-bottom:1px solid #eee;">
            <td style="padding:6px; text-align:center;font-size:12px;">{{ $item['designation'] }}</td>
            <td style="padding:6px; text-align:center;font-size:12px;">
                ${{ $item['basic'] }} FLAT RATE / Day
                <br><span style="font-size:11px;text-align:center; color:#777;">(8.00am to 19.00pm)</span>
            </td>
            <td style="padding:6px;text-align:center; font-size:12px;">${{ $item['ot'] }} / Hr</td>
        </tr>
        @endforeach
    </tbody>

</table>


    <!-- TERMS -->
    <div
        style="border-top:1px solid #ccc; border-bottom:1px solid #ccc; padding:6px 0; font-size:12px; line-height:1.4; margin-bottom:10px;">
        <h4 style="font-size:12px; font-weight:700; margin-bottom:6px;">Terms & Conditions:</h4>

        <p><b>1. Working Hours:</b> Monday–Saturday 8:00–19:00, 2 hrs compulsory OT. After 19:00 flat rate.</p>
        <p><b>2. Transport & Accommodation:</b> Provided by Quality Technology.</p>
        <p><b>3. Time Cards:</b> Signed daily & submitted within 2 working days after each 15-day cycle.</p>
        <p><b>4. Invoices:</b> Submitted every 15 days.</p>
        <p><b>5. Payment Terms:</b> 7 days. Non-payment allows stopping of work.</p>
        <p><b>6. Medical:</b> Client must inform immediately.</p>
        <p><b>7. Termination:</b> 7 days written notice.</p>
        <p><b>8. Replacement:</b> Provided if worker not up to standard.</p>
    </div>

    <!-- CLOSING NOTE -->
    <p style="margin:5px 0; font-size:12px">We trust the quotation meets with your requirement. Please do not hesitate to contact Mr. {{ $quotation->employee->username ?? 'N/A' }} ({{ $quotation->employee->phone ?? 'N/A' }}) for any clarification.</p>
    <p style="margin:5px 0 10px 0; font-size:12px">Thank you and look forward to being of service to you and your esteemed company.</p>

    <!-- SIGNATURE TABLE -->
    <table width="100%" style="margin-bottom:20px;font-size:11px; font-family:Tahoma; ">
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

