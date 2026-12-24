<script>
    function CreatePDFfromHTML() {
    var HTML_Width = $(".invoi").width();
    var HTML_Height = $(".invoi").height();
    var top_left_margin = 10;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".invoi")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("agreement.pdf");
     });
}
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<style>
    ol{margin:0 0 1.5em;
  padding:5px 20px;}
    ol li{margin-bottom: 14px;
   padding: 0 0 0 10px;
    line-height: 1.5;
    list-style: auto;
}
ul li{line-height: 1.5;}
 
.table-bordered td{padding: 9px;
    border-color: #000;}
ol li ul li{list-style: lower-roman;
    text-indent: 0; 
    padding: 0 0 0 8px;}
 p,ul,li {
    font-size: 1rem;
    margin-bottom: .5rem;
    line-height: 1.4rem;
}
.ll li{ list-style: disc; margin-bottom: 3px }
.ll{margin-top: 12px}
</style> 
<div class="content-inner container-fluid pb-0" id="page_layout">
    <?php include 'profile_top.php';?>   
    <div class="row mt-5">        
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                          <?php  if(empty($user->agreement)){?>
                             <button class="pull-right btn btn-warning m-2" onclick="CreatePDFfromHTML()"><i class="fa fa-download"></i> Download</button> 
                         <div class="col-lg-12 invoi" id="invoi">  
                            <h3 class="text-center mt-5 mb-3 text-bold"> SERVICES AGREEMENT</h3>
                            <p> <b>THIS <?= $this->wconfig->company;?> SERVICES AGREEMENT</b> (together with all appendices, addenda, and schedules attached hereto, this
"Agreement"), is executed at New Delhi effective as of [<?= date('d/m/Y',strtotime($user->date));?>], by and between:</p>
                            
                            <p><b><?= $this->wconfig->company;?></b>, a company incorporated and existing under the provisions of Companies Act of 1956 having its registered office at 801-802, 8th Floor, KLJ Tower, Plot No. B-5, NSP, Pitampura, Delhi - 110034</p>

                            <p>(Hereinafter referred to as <b>"Service Provider"</b> which means and include, unless repugnant to the context or meaning thereof
                                mean and include its liquidators, successors, receivers and assigns) of the ONE PART; And<br>
                            <b><?= $user->company;?> (<?= $user->username;?>)</b>, a company incorporated and existing under the provisions of Companies Act of 1956 and
    having its registered office at <?= $user->address;?> <?= $user->city;?> <?= $user->state;?> <?= $user->pincode;?></p>

                            <p>(Hereinafter referred to as <b>"Merchant"</b> which means and include, unless repugnant to the context or meaning thereof mean
    and include its Affiliates, liquidators, successors, receivers and permitted assigns) of the OTHER PART.</p>

                            <p><b>"Service Provider"</b> and <b>"Merchant"</b> are hereinafter individually and collectively referred to as <b>"Party"</b> and <b>"Parties"</b>
    respectively, as the context may require.</p>
                            <p><b>WHEREAS</b><br>
1. Merchant is inter alia engaged in the business of Manufacturer].<br>
2. Service Provider is inter-alia engaged in the business of providing diversified delivery services and other
services to selected merchants.</p>
                            <p>NOW THEREFORE, in consideration of the mutual covenants and agreements set forth in this Agreement and for other good
and valuable consideration, the sufficiency of which is acknowledged by the Parties, the Parties hereby agree as follows:</p>
                            <ol>
                            <li><b>DEFINITIONS:</b> <br>                               
Unless the context otherwise provides or requires, the following words and expressions used in this Agreement shall
have the meaning as provided to them herein below:<br>
<b>'Business Day'</b> means a day (other than Sunday, national holidays and bank holidays in the territory) on which
nationalized banks are open in India for the conduct of banking business and comprising of normal working hours.
<b>'Consignee'</b> means a person to whom the Shipment has to be delivered, as mentioned in the manifest shared by the
Merchant.<br>
<b>'Delivery and/ or Delivery Service'</b> means (a) collection of the Shipments by Service Provider from the location(s)
agreed between the Parties; and (b) the delivery of such Shipments to the Customers at the location designated by the
Customer and taking the receiver‟s confirmation signatures of receipt; Delivery or its other grammatical variations shall
be construed accordingly.<br>
<b>'Delivery Personnel'</b> means the person engaged by Service Provider for the Delivery or Returns (as defined herein
below) of the Shipments.<br>
<b>'Freight'</b> means fees paid for shipments transported by water, land or air.<br>
<b>'Shipment'</b> means goods handed over to the Service Provider by the Merchant for Delivery. </li>
                            <li>
<b>TERM: </b>This Agreement shall be effective on the date of the execution of this Agreement (<?= date('d-M-Y',strtotime($user->date));?>). The
Agreement shall be valid, legal and binding from the Effective Date unless terminated by either Party in accordance with
this Agreement.</li>
                            <li><b>SCOPE OF DELIVERY SERVICES</b>: The Service Provider shall provide Delivery Services to the Merchant in
accordance with the detailed scope of services given in Annexure – I ("Scope of Services").</li>
                            <li><b>FEES</b>: The Fees shall be calculated as per the matrix set out in Annexure II.</li>
                            
                            <li><b>TERMS OF PAYMENT</b>:
The Service Provider shall issue an invoice to the Merchant at the beginning of each calendar month for the Delivery
Services that have been rendered during the previous month with the terms of this Agreement. The Merchant shall make
the payment to the Service Provider within 30 (thirty) days from the date of submission of the invoice ("Due Date").
If the Merchant defaults in making the payment of the Fees within the Due Date, then the Merchant shall levy a penalty
on the unpaid invoiced amount at a rate equivalent to 1% above the State Bank of India's Prime Lending Rate
(prevailing on the Due Date).<br>
Merchant shall raise any dispute in the invoice within 07 (seven) days of receipt of invoice ("Dispute Date") and any
disputes raised after the Dispute Date shall be considered invalid. Notwithstanding anything contained above, the
Merchant shall in no circumstance withhold the Fees payable to the Service Provider on grounds of any dispute in the
invoices. The Merchant expressly agrees not to withhold any undisputed amount on account of a dispute in the invoice.
All such disputes if raised within the Dispute Date shall be mutually resolved by the Parties within 30 (thirty) days and
all pending payments by either Party should be settled within 5 (five) days of the settlement of the dispute.<br>
If the Merchant fails to make the payment against an invoice for any reason whatsoever, the Service Provider reserves
the right to terminate the agreement with immediate effect.</li>

                            <li><b>OBLIGATIONS OF THE MERCHANT</b><br>
The Merchant shall ensure that the manifest shared for initiation of the Delivery Services is correct and complete in all
respects and is as per the format shared by the ServiceProvider.<br>
The Merchant shall not book / handover or allow to be handed over any Shipments which are banned, restricted, illegal,
prohibited, stolen, infringing of any third party rights, hazardous or dangerous or in breach of any tax laws and Service
Provider shall not be liable for the Delivery of any such Shipments. Without prejudice to the generality of the aforesaid,
an indicative list of the banned or prohibited items is given in <b>Annexure III</b>.<br>
The Merchant shall ensure that the packaging of the Shipment is safe, proper and adequate to withstand the normal
transportation and environmental hazards and in compliance with applicable laws. The Service Provider shall not be
liable to pick-up a Shipment if it packaging is tampered or notproper.<br>
Said To Contain Basis & Inspection: It is expressly understood by and between the Parties that all Shipments agreed to
be delivered by the Service Provider are on “SAID TO CONTAIN BASIS” i.e. the Service Provider shall be under no
obligation and is not expected to verify the description and contents of the Shipments declared by the Merchant on the
docket and as such, the Merchant shall undertake and ensure to make proper, true, fair, correct and factual declaration
on the docket regarding description and value of Shipments. Further, the Service Provider is not responsible in any way
whatsoever for the merchantability of the Shipment.<br>
Notwithstanding anything contained in this Agreement, the Service Provider has the right however, not an obligation, to
inspect any shipment consigned by the Merchant to ensure that all the items are capable of carriage to the destination
within the standard operating procedure and handling methods. At no point in time does the Service Provider warrant
that any particular Shipment to be delivered is capable of carriage without infringing the law of any state of the country
from/ to or through which the Shipment may be carried. The Service Provider reserves the right to refuse to deliver the
Shipments that do not conform to these terms and conditions without assigning any reasons whatsoever.<br>
The Merchant shall provide all regulatory/ statutory approvals in electronic/ physical format as required by the Service
Provider to perform Delivery Services under this Agreement.</li>
                           
                           <li><b>INSURANCE</b><br>
It is agreed between the Parties that only one Party shall cover the risks and take additional liability for marine insurance which shall be as mutually agreed between the Parties.<br>
<div class="table-responsive">
<table class="tabel mt-2">
    <tr><td><b>a)	For B2B:</b> If the shipment is covered by insurance, the service provider will issue a Credit Note (CN) equivalent to upto 80% of the shipment's value. In the event that the shipment is not registered with any insurance, the service provider will furnish a Certificate of Fact (COF). In such instances, the client has the option to file a claim for the shipment's value through their respective insurance company.</td>
        </tr>
    <tr><td><b>b)	For B2C:</b> If the shipment is covered by insurance, the service provider will provide a Credit Note (CN) up to the value of INR 2,000. In cases where the shipment is not registered with insurance, the service provider will proceed with a (COF)..</td></tr>
</table>
</div>
<h4 class="mt-5">Standard Operating Procedure for Insurance Claims</h4>
<ol class="mt-2">
    <li><b>Scope of Coverage :</b><br>
        This policy covers all marine losses i.e. all in-transit losses such as damage to shipments through road
accident, fire, burglary (of truck) and short delivery (only if there is a remark on the POD).
Exclusions: shipments lost in our facility (i.e. all non-transit losses and not covered in this policy)
    </li>
    
    <li><b>Insurance Applicability :</b><br>
Insurance claim shall be processed through us for only those clients who have opted to take
insurance through us. The same needs to reflect in the Client agreement. CN will have to be
processed for those Clients.
For all other clients who have not opted for insurance through us, COF shall be issued.
</li>

<li><b>Claim Intimation :</b><br>
Once an incident occurs, basic information i.e. loss amount, loss location and contact person details
are required, along with that below are the standard documents requirement to initiate the intimation:
<ul class="ll">
<li> LR Copy (with remarks)</li>
<li> Damage photos</li>
<li> Invoice Copy</li>
<li> Declaration from Consignee (regarding short/Damaged/Non-Delivery)</li>
<li> Signed & stamped Monetary claim letter</li>
<li> Basis of claim amount against invoice value (Item wise bifurcation)</li>
</ul>
</li>
<li>
    <b>Survey Report :</b><br>
    Based on all the observations and documentation a survey report is prepared by the surveyor.<br>
<b class="text-right">*Documents to be submitted within 2 days after receiving LOR*</b>
</li>
<li><b>Final Assessment :</b><br>
    After checking all the documents and survey report, final loss assessment is done by the surveyor.<br>
<b class="text-right">NOTE: All Damaged shipments are salvaged</b></li>

<li><b>Deductibles under Policy :</b><br>
Flat Rs. 10,000+ Salvage value of the damage is deductible under all the claims filed under this policy,
also the remittance of insurance claim amount will be up to 80%</li>

<li><b>Important Points to Note: :</b><br>
    <ul class="ll">
<li> The timelines for claim settlement shall start once all the required formalities are completed
(claim investigation / document submission / Survey report generation etc.)</li>
<li> Each claim shall have a certain salvage value associated with it. The determination of
salvage value will be arrived at by the independent surveyor. The claim will not be
processed until the Client agrees to the salvage value amount.</li>
<li> For all claims above Rs.50,000, Insurer will appoint an independent surveyor who will
generate a survey report based on the facts collected from the actual visit to the consignee
premises.</li>
<li> All survey reports shall have a compulsory consent of the Client or person representing the
Client.</li>
<li> The final claim settlement amount will be arrived in the following manner: Net claim
settlement amount = Claim amount – Salvage Value – Compulsory Deductible.</li>
<li> All the facts provided by the Client should be true and any false facts received for whatever
reason can lead to nullification of the claim. Standard Operating Procedure for Insurance
Claims.</li>
<li> In cases where the claim is rejected where the customer is found to be claiming false
damages/ givesincorrect information during investigation, then in such case <?= $this->wconfig->company;?>
is under no obligation to get the claim settled through the Insurer and the Client shall
indemnify <?= $this->wconfig->company;?> against any loss, expense or damage incurred by
<?= $this->wconfig->company;?>.</li>
<li> The claims will be entertained provided the Proof of Delivery (POD) issued at the time of
delivery has adequate remarks suggesting a loss or any damage.</li>
<li> Any claim raised after 2 days from the delivery date will not be entertained.</li>
<li> Used, import tail-end transit and return goods are covered as per ITC-B Clause + SRCC
Clause + TPND i.e. any claim will only be admissible if the loss or damage is caused due
to Fire, lightning, breakage of bridges, collision with or by the carrying vehicle, overturning
of the carrying vehicle, derailment or accidents of like nature to the carrying railway
wagon/vehicle.</li>
    </ul>
    </li>

<li><b>Specifically Excluded items (not covered in our policy): </b><br>
    <ul class="ll">
<li> Bulk shipment unless carried in ISO Tank containers or purpose-built road or rail tank conveyance.</li>
<li> Bloodstock, livestock and living creature.</li>
<li> Bottled spirit.</li>
<li> Cigarettes.</li>
<li> Deeds, securities, treasury notes, and the like including Passports.</li>
<li> Designs, patterns, plans, manuscripts and all such documents.</li>
<li> Antiques, Works of arts and fine arts.</li>
<li> Money (Including bank notes and coin currencies.</li>
<li> Precious stones and metals (Including but not limited to bullion and jewelleries).</li>
<li> Stamps, Duty Stamps, Tickets and the like.</li>
<li> Motor vehicles, aircraft, water-craft and the like.</li>
<li> Arms, ammunitions and explosives.</li>
<li> Cement.</li>
<li> Charity goods and/or humanitarian aid.</li>
<li> Furs and fur garments.</li>
<li> Old/Used Household goods and personal effects.</li>
<li> Prototypes and one of a kind interests.</li>
<li> Gases (Including compressed air of gas appliances).</li>
<li> Indian Postal Articles</li>
<li> Poisonous /Toxic Articles.</li>
<li> Radioactive materials.</li>
<li> Precious and Semi-Precious items.</li>
    </ul
    </li>
</ol>
    
<div class="table-responsive">
<table class="tabel table-bordered mt-2">
    <tr><td width="50%">[ ]  Yes, If the Merchant agrees to not take insurance from
any other insurance provider, then the Service Provider will facilitate insurance cover for the Merchant to safe guard
the risks that maya rise, through it “sown insurance policy
covering goods against standard fire, special perils
insurance and burglary including theft insurance. Refer to
Annexure II for the insurance charges.
</td>
        <td rowspan="2" width="50%" style="text-align: center; vertical-align: baseline;"><b>Please Sign Here :</b></td></tr>
    <tr><td>[ No ] No, If Merchant agrees to insure the goods on its own,in such circumstances, <?= $this->wconfig->company;?> liability will
only be subject to limitation of liability clause as given Below.
</td></tr>
</table></div>
</li>

<li><b>CONFIDENTIALITY:</b> Both Parties agree that they shall hold confidential and not disclose to any third party, any
proprietary information, or any other information pertaining to the business of either Party and not available in the
public domain <b>(“Confidential Information”)</b>.</li>

<li><b>INDEMNITY:</b> Both the Parties agree to indemnify, defend and hold the other Party harmless from and against claims,
demands, actions, liabilities, costs, interest, damages and expenses of any nature whatsoever (including all legal and
other costs, charges and expenses) incurred or suffered by the other Party, arising out of any (a) any wrongful or
negligent act or omission ofthe other Party;(b) any breach ofthe other Party‟s obligations under this Agreement; and,
(c) any Customer/ third party action or claim made against the other Party, by reason of any actions undertaken by the
other Party arising out of its obligations under this Agreement. The rights, powers, privilege and remedies provided in
this Indemnity are cumulative and not exclusive of any rights, powers, privileges or remedies provided by law.</li>

<li><b>TERMINATION:</b> Either Party may terminate this Agreement on the occurrence of any of the following events;
Immediately, if either Party is declared insolvent or bankrupt or is unable to pay its debts or makes a composition with
its creditors or if either Party is dissolved or wound up compulsorily or if an order made or an effective resolution is
passed for the winding up of the such Party.<br>
Either party shall have the right to terminate this Agreement by giving a thirty (30) days priornotice of termination.
In the event of any termination of this Agreement, Merchant shall promptly and forthwith make payments of all the
Fees accrued or due to the Service Provider.</li>

<li><b>LIMITATION OFLIABILTY:</b><br>
Under no circumstances will the Service Provider or any of its director, officer, employee, agent or contractor be liable to the Merchant for indirect, incidental, consequential, special or exemplary losses or damages arising from the Agreement, under tort, common law or under public policy, even if the Service Provider has been advised of the possibility of such damagesbut not limited to, loss of revenue, loss of good will or anticipated profits or lost business and be liable for any loss of data or any interruption of any property due to any cause.<br>
The maximum liability of the Service Provider and the sole and exclusive remedy of the Merchant for the damage or loss or theft or misappropriation of any Shipment or cash caused due to gross negligence and willful misconduct of Service Provider shall be limited to INR 5,000/- (Five Thousand only) per Shipment or the actual amount of cash or the Shipment value shared in the manifest whichever is lower.<br>
The liability of the Service Provider for any loss or damage to a Shipment for an amount higher than INR 2,000 shall be limited to providing the Merchant with a Certificate of Fact („COF‟) to enable to Merchant to claim the amount from its Insurance provider.<br>
The total aggregate liability of the Service Provider shall be limited to 25% (twenty five percent) of the Freight paid by the Merchant to the Service Provider during the preceding 1 (one) month from the date of the cause of action leading to the breach.</li>
 
<li><b>NOTICES AND CONTRACT REPRESENTATIVES:</b><br>
Any notice provided for in this Agreement shall be in writing and shall be sent by postage, prepaid registered post with
acknowledgement due or by recognized courier service, to the relevant party at its address set out below:
In the case of notices to Service Provider:<br><br>
<b>Mr. Gaurav Sharma</b><br>
<b>Address:</b> - <?= $this->wconfig->address;?><br>
<b>Email:</b> <?= $this->wconfig->email;?><br>
<b>GST- <?= $this->wconfig->gst;?></b><br><br>

In the case of notices to the Merchant:<br>
<b>Mr. <?= $user->first.' '.$user->last;?></b><br>
<?= $user->phone;?><br>
<b>Address:</b> <?= $user->address;?><br>
<?= $user->city;?> <?= $user->state;?>-<?= $user->pincode;?><br>
<b>Email and POC :</b> <?= $user->email;?> – Mr. <?= $user->first.' '.$user->last;?><br>
<b>GST- <?= $user->gst;?> </b><br><br>

All notices shall be deemed to have been validly given on (i) the business day immediately after the date of transmission, if
transmitted by email; or (ii) in case sub-clause (i) does not apply, the expiry of 7 (seven) business days after posting, if sent
by post. Either Party may, from time to time, change its address or representative for receipt of notices provided for in this
Agreement by giving to the other Party not less than 10 (ten) days‟ prior written notice.</li>

<li><b>MISCELLANEOUS:</b><br>
    <ul>
        <li> <b>Governing Law and Dispute Resolution:</b> This Agreement shall be governed by the laws of India, for the time being in force and
the courts at New Delhi shall have exclusive jurisdiction to preside over matters arising hereunder. The Parties shall first endeavor
to resolve their disputes amicably within fifteen (15) days from the date on which the dispute was first notified. In the event, the
Parties fail to resolve the dispute amicably, the dispute shall be referred to arbitration. If the Parties are not able to agree on a sole
arbitrator, a panel of three arbitrators shall be appointed wherein each Party shall appoint one arbitrator within 15 days of the
expiry of the matter being referred to arbitration, and the two arbitrators together shall appoint the presiding arbitrator within 15
days of the appointment of the last of the two arbitrators. The venue/seat of Arbitration shall be Gurgaon and the language of
arbitration shall be English. A dispute shall be deemed to have arisen when either Party notifies the other Party in writing to that
effect.</li>
        <li><b> Waiver:</b> No modification, amendment, supplement to or waiver of this Agreement or any of its provisions shall be binding upon
            the Parties hereto unless made in writing and duly signed by both the Parties.</li>
        <li><b> Severability:</b> In the event any one or more of the provisions of this Agreement shall, for any reason, be held to be invalid, illegal
or unenforceable, the remaining provisions of this Agreement shall be unaffected, and the invalid, illegal or unenforceable
provision(s) shall be replaced by a mutually acceptable provision(s), which being valid, legal and enforceable, comes closest to
the intention of the Parties underlying the invalid, illegal or unenforceable provision(s).</li>
        <li><b>Entirety:</b> This Agreement together with all Recitals, Appendices, Exhibits, Schedules, Attachments and Addenda attached hereto
constitute the entire agreement between the Parties and supersedes all previous agreements, promises, representations,
understandings and negotiations, whether written or oral, between the Parties with respect to the subject matter hereof.</li>
        <li><b>No assignment:</b> Service Provider must not assign, transfer, charge or otherwise encumber, create any trust over or deal in any
manner with this Agreement or any right, benefit or interest under it, nor transfer, no vate or sub-contract any of Service Provider‟s
obligations under it without the prior written consent of <?= $this->wconfig->company;?></li>
        <li><b>Successors:</b> This Agreement binds the successors and assigns of the respective Parties with respect to all covenants herein, and
cannot be changed except by written agreement signed by both Parties.</li>
        <li><b>Compliance with Laws:</b> Each Party hereto agrees that it shall comply with all applicable local laws, ordinances and codes in
performing its obligations hereunder. Further, each Party shall establish and maintain all proper records (particularly, but without
limitation, accounting records) required by any law, code of practice or corporate policy applicable to it from time to time.</li>
        <li><b>Force Majure: </b>Neither party shall be deemed to be in material breach of the Agreement, or otherwise be liable to the other, by
reason of any delay in performance or nonperformance of any of its obligations or loss of Shipments, other than the payment of
money, under this Agreement, caused by an event or occurrence beyond its control or remedy (a “Force Majeure Event”),
including, without limitation, Acts of God, natural disasters, acts of civil or military authority, government priorities, fire, floods,
epidemics, quarantine, energy crises, strikes, wars, riots, terrorist acts or accidents, provided storage charges shall continue to
accrue during the continuation of the Force Majeure Event. Immediately upon discovery of a Force Majeure Event, the affected
Party shall immediately notify the other Party. The date for performance of any obligation under the Agreement which is delayed
by a Force Majeure Event, shall be suspended for a period equal to the delay caused by such event, but in no event shall such
suspension extend the Term (as hereinafter defined). If such Force Majeure Event results in a delay that continues for a period
exceeding seven (7) days or more, the Parties shall meet in order to agree upon the best solution under the circumstances. In the
event no reasonable solution can be agreed upon, either Party may give the other written notice of termination of the Agreement,
which termination shall be effective thirty (30) days after such notice, unless the Force Majeure Event has been removed or
obviated within such thirty (30) day period; provided that any termination of the Agreement shall not relieve the Merchant of its
obligation to pay any money due to the Service Provider as of the date of such termination.<br><br>
IN WITNESS WHEREOF, authorized officers of the Parties hereto have duly executed this Agreement as of the date first
above written.<br><br>
<table class="table table-bordered mb-3">
    <tr><td width="50%">
        <?= $this->wconfig->company;?><br><br>
        Sign: <br><br><br><br>
        Name: <?= $this->wconfig->name;?><br><br>
        Title: Director <br><br>
        DATED:<?= date('d/m/Y', strtotime($user->date));?>
        </td>
        <td>
        <?= $user->company;?><br><br>
        Sign: <br><br><br><br>
        Name: <?= $user->first;?> <?= $user->last;?><br><br>
        Title:   <br><br>
        DATED:<?= date('d/m/Y', strtotime($user->date));?>
        </td></tr>
</table>
        </li>
    </ul></li>
                            </ol>
                            <h5 class="text-center text-bold">ANNEXURE I: Scope of Work</h5>
                            <ol>
                                <li>
                                    <b> Delivery of the Shipments</b>
                                    <ul>
<li> The Service Provider will allocate and send Delivery Personnel to the location(s) mutually agreed with the Merchant on any
    Business Day as required by the Merchant to pick up the Shipments for providing Delivery Services.</li>
<li> The Service Provider shall provide the Merchant a list of pin codes of the areas lying within the territory where the Service
Provider will make the Delivery or Returns of the Shipments reasonably within the timeline from the time of collection of
the Shipments from the mutually agreed locations of the Merchant; This list may be updated by the Service Provider from
time to time.</li>
<li>In the event the Service Provider is unable to deliver the Shipments to the Consignee, the Service Provider shall inform the
Merchant regarding the same and initiate RTO of such Shipments at an additional cost as mentioned in Annexure II. All costs
associated to the RTO movement will be borne by the Merchant.</li>
<li><b>PODs</b><br>
It is understood that at the time of delivering the Shipment in case of Delivery and/ or Returns, the Service Provider shall
obtain the signature of the Consignee or his representative on a document which is referred to as a Proof of Delivery
("POD"). The Service Provider will not bear any liability on the Shipment once the same has been delivered to the
Consignee. The Service Provider shall make available to the Merchant, any POD‟s as maybe required by the Merchant if
such request is raised within 15 (fifteen) days of the date of delivery of the Shipment. The Service Provider will be under no
obligation to provide proof of delivery of the Shipment beyond such period.</li>
<li><b>Demurrage</b><br>
In case of non-acceptance of Shipments by the Merchant or the Consignee, except for reasons such as damage of the product where such damage is attributable solely to the Service Provider, the Service Provider reserves the right to levy suitable demurrage charges as provided in Annexure II below, for extended storage of such products for any period exceeding 5 (five) days from t he date of the first Delivery attempt, and up to 15 (Fifteen) days from such date. However, if the Merchant fails to remove the products from the warehouse of the Service Provider beyond the 15 (Fifteen) days’ time period, the Merchant shall expressly waive all rights over the products and the Service Provider shall be free to dispose-off the said products in the most suitable manner. after 15 days will charge 1/-per Kg extra.</li>
                                    </ul>
                                </li>
                            </ol>
                            
                            <h5 class="text-center text-bold mt-3 mb-3"><b>ANNEXURE II: Commercials</b></h5>
                            <ol>
                                <li>All Statutory Taxes, Cess, Levies(including Service Tax) will be extra as applicable and as per the prevailing rates.</li>
                                <li>Service Charge as per the above table will be levied on total amount of entry/exit tax/octroi/sales tax as applicable and
levied by any regulatory authority (including any penalties that may be levied due to the Merchant’s failure to deposit
such taxes as per the rules) that the Service Provider has to bear on behalf of the Merchant in the course of providing the
Services as envisaged. Service Charge will be applied at 5% of all such amounts paid by the Service Provider on behalf
of the Merchant as described above.</li>
                                <li> The Merchant ought to provide in the manifest the correct dead-weight and volumetric dimensions of each shipment
handed over to the service provider.</li>
                            </ol>
                            
                            <h5 class="text-center text-bold mt-3 mb-3">ANNEXURE III: List of banned or Prohibited Item</h5>
                            <p><b> Prohibited Items List:-</b></p>
                            <ul style="padding-left: 12%">
	<li>Narcotics and Drugs, Tobacco</li>
	<li>Oil-based paint and thinners (flammable liquids) Industrial solvents</li>
	<li>Insecticides, garden chemicals (fertilizers, poisons) Lithium batteries</li>
	<li>Magnetized materials</li>
	<li>Machinery (chain saws, outboard engines containing fuel or that have contained fuel) Fuel for camp stoves, lanterns, torches or heating elements</li>
	<li>Automobile batteries Infectious substances</li>
	<li>Any compound, liquid, or gas that has toxic characteristics Bleach</li>
	<li>Flammable adhesives Arms and ammunitions</li>
	<li>Dry ice (Carbon Dioxide, Solid)</li>
                            </ul>
                            <p><b>  Illegal Items List:-</b></p>
                            
                            <ul style="padding-left: 12%">
                                <li>Precious stones, gems and jewelry</li>
                                <li>Uncrossed (bearer) drafts / cheque, currency and coins</li>
                                <li>Poison</li>
                                <li> Firearms, explosives and military equipment.</li>
                                <li> Hazardous and radioactive material</li>
                                <li>  Foodstuff (perishable) and liquor</li>
                                <li> Any pornographic material</li>
                                <li> Hazardous chemical item</li>
                             </ul> 
                             <p>In the event that the Client ships the specified items without adhering to the agreed-upon terms and conditions, the Client shall be liable to pay a penalty of Rs 25 lakh (Indian Rupees Twenty-Five Lakhs) to the Company.

</p>
<p><b>Acceptance</b><br>

By signing below both parties agree to enter into uphold and enforce the entire terms of this agreement.
</p>
                         </div>  
                   
                        <?php } else {?>
                        <div class="col-lg-12">     
                          <a class="pull-right btn btn-warning m-2" href="<?= base_url().'uploads/profile/'.$user->agreement;?>" download><i class="fa fa-download"></i> Download</a> 
                            <embed src="<?= base_url().'uploads/profile/'.$user->agreement;?>" style="width:100%; height: 750px" />
                        </div> <?php }  ?>
                     </div> 
            </div>
        </div>
    </div>
</div>
 