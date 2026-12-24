
<script>
function CreatePDFfromHTML() {
    var HTML_Width = $(".api").width();
    var HTML_Height = $(".api").height();
    var top_left_margin = 10;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".api")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("api.pdf");
     });
} 
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<style>
    .card h4 {
        font-size: 1.1rem;
    color: #7939cc;
}
.url {
    background: #fff59d;
    padding: 11px;
    font-weight: 600;
    width: fit-content;
}
    ol{margin:0 0 1.5em;
  padding:0;
  counter-reset:item;}
    ol li{margin-bottom: 14px;
    padding: 0 0 0 24px;
  text-indent:-21px;
  list-style-type:none;
  counter-increment:item;
}
ol>li:before {
  display:inline-block;
  width:1.5em;
  padding-right:0.5em;
  font-weight:bold;
  text-align:right;
  content:counter(item) ".";
}
.table-bordered td{padding: 9px;
    border-color: #000;}
ol li ul li{list-style: lower-roman;
    text-indent: 0;
    padding: 0 0 0 8px;}
</style> 
 
<div class="content-inner hlo container-fluid pb-0" id="page_layout">  
        <div class="col-12 mt-3" style="display: inline-block;">
                    <button class="pull-right btn btn-warning rounded-pill m-2" onclick="CreatePDFfromHTML()" ><i class="fa fa-download"></i> Download</button> 
        </div>
        <div class="card api" id="api">
            <div class="card-body">
                <div class="col-lg-12">  
                    <h2 class="text-center card-title blue mb-3 text-bold">B2C API Integration Document</h2>
                    <h3>Introduction</h3>
                    <p>Welcome to the B2C-API Developer Hub! Here, you'll find detailed guides and documentation to help you get started with the TRUXCARGO API quickly and easily. If you encounter any issues, our support is available to assist you. The Truxcargo B2C API follows a RESTful structure, with intuitive, resource-based URLs, and utilizes HTTP response codes to indicate errors. We also support cross-origin resource sharing (CORS), enabling secure interaction with our API from client-side web applications.</p>
                    <div class="table-responsive border rounded">
                    <table class="table-responsive table table-striped">
                        <tbody><tr style="text-align: left;background-color: #4b49ac;color: white;font-size:15px;">
                                <th width="25%"><b>Business Terminology</b></th>
                                <th><b>System Concepts</b></th>
                            </tr>
                            <tr>
                                <td>Waybill</td>
                                <td>Unique Tracking number for every shipment</td>
                            </tr>
                            <tr>
                                <td>Order ID</td>
                                <td>Associated ID with every shipment, which ideally should be unique</td>
                            </tr>
                            <tr>
                                <td>Key</td>
                                <td>Only Authentication Parameter which will access all the APIs</td>
                            </tr>
                            <tr>
                                <td>Warehouse</td>
                                <td>Warehouse location from where actual shipments or orders will be picked.</td>
                            </tr>
                            <tr>
                                <td>Services Types</td>
                                <td><strong>Prepaid, COD, To-Pay and Franchise-ToPay shipments</strong>: Picking up products from client warehouses and delivering them to end customer or back to the origin.   </td>
                            </tr> 
                        </tbody>
                    </table>
                    </div>
                    <hr>
                    <h3 class="mt-5">Package Lifecycle</h3>
                    <p>Any package travels to end customer with the involvement of client and Truxcargo. For Truxcargo  is a term used to describe the movement of goods from a transportation hub to a final destination in the home and from consignee's address to client warehouse location.</p>
                    <p>As soon an order gets placed by customer or end client, softdata receives at business end of client(in website/or any other interface by which customer creates order), which needs to be pushed to Truxcargo system to create the same order for us.</p>
                    
                    <p>To successfully place genuine order,it is mandate to identify first that the pincode is servicable by us or not, only then order should get created at our Truxcargo system which is identified by waybill which is a unique number that is assigned to every order.</p>
                    <p>Later stage involves the generation of packing slip that should hold bar code for us to scan the shipment, and informing Truxcargo for the pickup of the shipment.</p>
                    <p>   Once shipment starts its journey,it can be tracked with the different scans and status at different stages.This is basically a simple forward flow where the shipment travels from client warehouse to end customer.</p>
                    <img src="<?= base_url('assets/images/cycle.png');?>" class="w-100">
                    <h4 class="mt-4 mb-3">Different Status and Scans For Every Package Life Cycle</h4>
                    <h5><b>New Status Types in system:</b></h5>
                    <div class="table-responsive border rounded">
                   <table class="table-responsive table table-striped" >
                        <tbody><tr style="text-align: left;background-color: #4b49ac;color: white;font-size:15px;">
                                <th width="25%"><b>Status</b></th>
                                <th ><b>Description</b></th>
                            </tr>
                            <tr>
                                <td><b>Manifested</b></td>
                                <td>When shipment’s soft data is API pushed/manually uploaded to HQ from client’s system</td>
                            </tr>
                            <tr>
                                <td><b>Not Picked</b></td>
                                <td>When Shipment is not physically Picked up from Client's Warehouse</td>
                            </tr>
                            <tr>
                                <td><b>In Transit</b></td>
                                <td>When a Shipment is in transit to its DC after physical pick up</td>
                            </tr>
                            <tr>
                                <td><b>Pending</b></td>
                                <td>When a shipment has reached DC but not yet dispatched for delivery</td>
                            </tr>
                            <tr>
                                <td><b>Dispatched</b></td>
                                <td>When a shipment is dispatched for delivery to end customer</td>
                            </tr> 
                            <tr>
                                <td><b>Delivered</b></td>
                                <td>When a shipment is accepted by the end customer</td>
                            </tr>
                            <tr>
                                <td><b>RTO</b></td>
                                <td>When a shipment is returned to Origin</td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    <hr>
                    
                    <h3 class="mt-4">Pre-Requisites For Integration</h3>
                    <p>To get your integration starts, there are few must to have checkpoints that should be completed which are as follows</p>
                    <p>**Client Account Information** Please contact your BD/CS relation manager in Truxcargo who is handling your account from business side for this. They will provide you the UserId and <b>API Key</b>(which is unique for each account to access the API URLs, it is 08-16 long in the string format)</p>
                    <h4 class="mt-4">REQUEST HEADERS</h4>
                    <p><b>Accept:</b> application/json<br><b>Content-Type:</b> application/json<p>
                    <hr>
                    <h3 class="mt-4">Steps Of Integration</h3>
                    <p>As per the business needs depending upon the scale and automation which one wants to achieve, classification among APIs are being done,i.e. Must To Have and Can Have</p>
                    
                    <h4 class="mt-4"><a href="#pincode">1. Check the pin-code serviceability</a></h4>
                    <p>API to check whether the pincode for delivery address is serviceable or not.</p>
                    
                    <h4 class="mt-4"><a href="#warehouse">2. Warehouses locations</a></h4>
                    <p>Pickup location are required to be created from where pickup has to be done. One time pickup location can also be created through Warehouse creation API.</p>
                    
                    <h4 class="mt-4"><a href="#order">3. Order creation</a></h4>
                    <p>The soft data of the shipment needs to be pushed to Truxcargo system via Order Creation API. While manifesting the order, waybill can be given in response. </p>
                    
                    <h4 class="mt-4"><a href="#label">4. Shipping label</a></h4>
                    <p>The packing slip api provides all information required to be on the shipment packing slip and a client can design it as per the requirement.</p>
                    
                    <h4 class="mt-4"><a href="#track">5. Track Shipment</a></h4>
                    <p>Order created in the system can be tracked via tracking API. Waybill will be the required input for this API.</p>
                    
                    <h4 class="mt-4"><a href="#cancel">6. Cancel the order</a></h4>
                    <p>You can use cancellation API, but you have to make sure that the order is in right state in order to be cancelled.</p>
                    
                    <hr>
                    <h3 class="mt-4 mb-3">Best practices for developer support</h3>
                    <p>1. Understand the REST URL call whether one is GET or POST</p>
                    <p>2. In every POST URL, authorization key needs to be passed which is (api-key) i.e., if API Key is 787yguhbhb7755667. </p>
                    <p>3. Complete testing should be done before moving into production</p>
                    <p>4. All production REST URLs are similar to TEST URL</p>
                    <p>5. For all operational queries,drop mail to support@truxcargo.com</p>
                    <p>6. For all technical queries, drop mail to kavita.sharma@truxcargo.com</p>
                    
                    <hr>
                     <div id="pincode" class="apidiv">
                    <h3 class="mt-4 mb-3">Pin-code Serviceability API</h3>
                    <p>The Pincode Serviceability API is used to validates whether the specific pincodes are serviceable or not.</p>
                    <h4 class="mt-4">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/orderb2c/serviceability/parameter</p>
                    
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample Pincode URL</div>
                                <div class="code-body">
                                    <p>https://b2b.truxcargo.com/api/truxapi/pincode/110034</p>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
  "status": true,
  "message": "Success",
  "data": [
    {
      "image": "https://b2b.truxcargo.com/assets/images/Logo_1.png",
      "title": "Lite",
      "center": "Delhi_Libaspur_L (Delhi)",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://b2b.truxcargo.com/assets/images/Logo_1.png",
      "title": "Economy",
      "center": "Delhi_Libaspur_L (Delhi)",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://b2b.truxcargo.com/assets/images/Logo_1.png",
      "title": "Cargo",
      "center": "Delhi_Libaspur_L (Delhi)",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/gati.png",
      "title": "",
      "center": "RANI BAGH",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/Smartr.png",
      "title": "",
      "center": "DELHI",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/vxpress.png",
      "title": "",
      "center": "DELHI NORTH=VX",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/Bluedart.png",
      "title": "",
      "center": "NEW DELHI",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/DTDC.png",
      "title": "B2B",
      "center": "NEW DELHI",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/ekart.png",
      "title": "B2B",
      "center": "Delhi",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/ekart.png",
      "title": "10Kg",
      "center": "DELHI",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/rivigo.png",
      "title": "",
      "center": "Delhi_Libaspur_L (Delhi)",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/Oxygen.png",
      "title": "",
      "center": "Delhi",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://b2b.truxcargo.com/assets/images/Logo_1.png",
      "title": "B2C",
      "center": "Delhi_Airport_GW (Delhi)",
      "status": "Yes",
      "oda": "No"
    },
    {
      "image": "https://truxcargo.com/assets/img/ekart.png",
      "title": "",
      "center": "Delhi_Libaspur_L (Delhi)",
      "status": "Yes",
      "oda": "No"
    }     
  ]
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                      <hr>
                     </div>
                     <div id="warehouse" class="apidiv">
                    <h3 class="mt-4 mb-3"> Warehouse Creation API</h3>
                    <p>Our system treats every pickup location from where order needs to be picked up as a warehouse, and hence before creating an order, the client warehouse needs to be created in our system.</p>
                    <p>Successful response of the API returns the details which have been passed in the fields of the payload in the API along with the success message in JSON format</p>
                    
                     <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/b2cwarehouse</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for warehouse creation</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"name":"client name",
"phone":"phone no",
"email":"abc@gmail.com",
"city":"Delhi",
"state":"Delhi",
"pincode":"110033",
"warehouse":"warehouse name",
"address":"full address"
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Successfully Add Warehouse.",
    "data": {
        "name": "warehouse name",
        "phone": "phone no.",
        "address": "address",
        "city" : "Delhi",
        "pin" : "110033",
        "country" : "India",
        "email" : "email id",
        "registered_name": "warehouse name",
        "registered_name": "address",
        "return_city" : "Delhi",
        "return_pin" : "110033",
        "return_state" : "Delhi",
        "return_country" : "India"
    },
    "success": true,
    "error": ""
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                     <div id="order" class="apidiv">
                    <h3 class="mt-4 mb-3"> Order Creation API</h3>
                    <p>Every time an order is created a unique waybill is dynamically assigned to it. Order creation required all the important details of products like ,seller details, warehouse details, quality checks, consignee name, phone and address and other important information.
                        <br> **E-waybill**: As per government guidelines, if the total shipment cost exceeds 50,000, then there is requirement of e-waybill, which needs to be passed from the client end.This is a mandatory field required at the time of order creation (if the shipment cost exceeds 50,000 INR)</p>
                    <h4 class="mt-4 mb-3"><b>Important Points which needs to be considered while order creation</b></h4>
                    <ol>
                        <li>Order ID should be unique for every new order manifested in our system ideally.</li>
                        <li>Payment_mode will be COD, Prepaid, To-Pay or Franchise-ToPay when the order is created</li>
                        <li>Pickup location to be passed in the API needs to be exactly the same as the name of the warehouse registered. The name is also case sensitive. An error is thrown to indicate any differences in the name of the pickup location.</li>
                        <li>Also, our system does not accept special characters in the REST API,<br>Characters: &, #, %, ; ,\</li>
                        <li>Mandatory Fields: Pin, phone and address are the mandatory keys to be passed in all shipment flows.</li>
                    </ol>
                    <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/orderb2c/creation</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for order creation</div>
                                <div class="code-body">
                                    <pre>{
"key": "test/Production Key",
"warehouse":"warehouse/pickup name",
"mode":"Prepaid",<small>// Prepaid/COD/To-Pay/Franchise-ToPay</small>
"cod_amount":0, <small>// number(when payment mode is COD then fill cod amount otherwise 0)</small>
"profit":"",  <small>// In case of franchise topay</small>
"description":"product name", 
"weight":"1", <small>// in kg</small>
"order_id":"order id",
"tracking_id":"reference id",
"qty" : "1",
"count": ["1"],
"length": ["20"], <small>// in cms</small>
"width": ["13"],
"height": ["14"],
"ewbn": "",  <small>// if product value is greater or equal to 50000</small>
"total_amount": "1130",
"hsn_code": "HSN CODE",
"seller_name":"seller name",
"seller_add" : "seller address",
"seller_inv" : "invoice no",
"insurance":"Yes", <small>// Yes/No</small>
"seller_tin" :"",
"email":"abc@gmail.com",
"name":"minaxi",
"phone":"1234567890",
"pin":"destination pincode",
"address":"destination address",
"city" :"destination city",
"state" :"destination state",
"partner" :"Shipping partner name"
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Successfully Added Order",
    "data": {
        "waybill": "45462565572",
        "shipping_charge":45.2
    }
}</pre>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    </div>
                    <div id="label" class="apidiv">
                    <h3 class="mt-4 mb-3">Packing Slip Creation API</h3>
                    <p>Packing slip API allows you to design a packing slip for a waybill number is again an advance API to integrate, as same shipping label can be fetched directly from the panel.</p>
                     
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/orderb2c/packagingslip</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for package slip</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"waybill":"4988310087054"
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "label": "data:image/png;base64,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",
    "type": "image"
}</pre>
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                     <div id="track" class="apidiv">
                    <h3 class="mt-4 mb-3">Order Tracking API</h3>
                    <p>Package tracking API retrieves the package details and the current status of the package.</p>
                     <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/orderb2c/tracking</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for tracking</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"waybill":"waybill no."
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
         "ShipmentData": [
           {
         "Shipment": {
        "Origin": "BLR_Hub (Karnataka)",
        "Status": {
          "Status": "RTO",
          "StatusLocation": "Bengaluru_East (Karnataka)",
          "StatusDateTime": "2013-11-11T17:13:31",
          "RecievedBy": "",
          "Instructions": "Cancelled the order|Shipment received | Package dispatched for RTO in RTO | Package dispatched for RTO in Incoming | RTO Delivered",
          "StatusType": "RTO",
          "StatusCode": null
        },
        "PickUpDate": "2013-10-17T17:14:21",
        "ChargedWeight": 0,
        "OrderType": "COD",
        "Destination": "Surat",
        "Consignee": {
          "City": "Surat",
          "Name": "sanjay",
          "Country": "India",
          "Address2": [
            "road,surat@@@.@@@infornt of nalanda school"
          ],
          "Address3": "",
          "PinCode": 395006,
          "State": "",
          "Telephone2": "",
          "Telephone1": [
            "26288668"
          ],
          "Address1": [
            "h/no-152,Dashrath Nagar Society,kapodra char rasta,varachha"
          ]
        },
        "ReferenceNo": "26288668",
        "ReturnedDate": null,
        "DestRecieveDate": null,
        "OriginRecieveDate": "2013-10-18T10:44:25.328000",
        "OutDestinationDate": null,
        "CODAmount": 818,
        "EWBN": null,
        "FirstAttemptDate": null,
        "ReverseInTransit": false,
        "Scans": [
          {
            "ScanDetail": {
              "ScanDateTime": "2013-11-11T17:13:31",
              "ScanType": "RTO",
              "Scan": "RTO",
              "StatusDateTime": "2013-11-11T17:13:31",
              "ScannedLocation": "Bengaluru_East (Karnataka)",
              "Instructions": "Cancelled the order|Shipment received | Package dispatched for RTO in RTO | Package dispatched for RTO in Incoming | RTO Delivered",
              "StatusCode": null
            }
          }
        ],
        "SenderName": "100bestbuy",
        "AWB": "72510016030",
        "DispatchCount": 1,
        "InvoiceAmount": 818
      }
    }
  ]
}
{
  "Error": "parameter ref_ids/ref_nos or waybill is required"
}
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                     <div id="cancel" class="apidiv">
                    <h3 class="mt-4 mb-3">Cancel Order API</h3>
                    <p>Cancel Order API facilitates cancellation of an existing package/order. It comes under advance API integration, as order can be cancelled from Panel as well.</p>
                    <h4 class="red bold">Allowed statuses to cancel a package</h4>
                    <p class="bold">Manifested</p>
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/orderb2c/cancel</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for cancellation</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"waybill":"4988310087054"
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Package 4988310087054 has been cancelled"
}</pre>
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                       <hr>
                       </div>
                    
                    <div  class="apidiv">
                    <h3 class="mt-4 mb-3">Shipping Charge API</h3>
                    <p>This API facilitates calculation of the shipping charges for the shipments. This is to be noted that it roughly calculates the charges and give approximated values only.</p>
                     
                    <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/orderb2c/shippingcharge</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for shipping Charge</div>
                                <div class="code-body">
                                    <pre>{
"key": "test/production key",
"origin":"110033",
"destination":"110085",
"mode":"Prepaid",
"cod_amount":0,
"profit":"",
"weight":"1",
"count": ["1"],
"length": ["20"],
"width": ["13"],
"height": ["14"],
"total_amount": "1130",
"insurance":"No",
"partner" :"Shipping partner name"
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Success",
    "shipping_charge": 86
}</pre>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    </div>
                     
                    <h3 class="mt-4 mb-3">Fetch All WayBill</h3>
                    <p>Fetch waybill API facilitates to fetch all waybill which are manifested from your panel.</p>
                   
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/orderb2c/</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for fetch waybill</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key"
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
        "shipment": [
            {
                "waybill": "4856210021685",
                "order_id": "1234",
                "customer": "John, Delhi, 110034",
                "warehouse": "Warehouse Name",
                "status": "Manifested",
                "payment_mode": "Prepaid",
                "quantity": "1",
                "cod_amount": "0",
                "date": "2021-03-03 11:53:11"
            },
            {
                "waybill": "4856210021686",
                "order_id": "1234",
                "customer": "John, Delhi, 110034",
                "warehouse": "Warehouse Name",
                "status": "Manifested",
                "payment_mode": "Prepaid",
                "quantity": "1",
                "cod_amount": "0",
                "date": "2021-03-03 11:53:11"
            }
        ]
    }
}</pre>
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                  <h3 class="mt-4 mb-3">Fetch All Warehouse</h3>
                    <p>Fetch warehouse/pickup point which are created from your panel.</p>
                   
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/warehouse/point</p>    
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for fetch warehouse</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key"
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
        "info": [
            {
                "warehouse": "NewPick",
                "name": "kavita",
                "phone": "9876543215",
                "address": "tarni street",
                "pincode": "250342",
                "city": "Sardhana",
                "state": "Uttar Pradesh"
            },
            {
                "warehouse": "NSP12",
                "name": "kavita",
                "phone": "9876543212",
                "address": "nsp gtl tower",
                "pincode": "110033",
                "city": "Delhi",
                "state": "Delhi"
            }
        ]
    }
}</pre>
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>  
            </div>  
        </div>  
    </div> 